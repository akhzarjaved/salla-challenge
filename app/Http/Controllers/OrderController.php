<?php

namespace App\Http\Controllers;

use App\Jobs\ChargePaymentJob;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        /**
         * NOTE: When using session-level cart caching, store carts by user_id.
         * This simplifies cart operations like clearing or updating for a specific user.
         * For now, we'll keep it as it is.
         */
        $cart = $request->session()->get('cart', []);

        $product = Product::find($id);

        /**
         * NOTE: Implemented 404 exception if the product is not found
         * We can also use Form Request class to validate the request data.
         */
        if (!$product) {
            abort(404);
        }

        /**
         * NOTE: Storing only product id in the cart
         */
        $cart[] = $product->id;
        $request->session()->put('cart', $cart);

        return redirect('/');
    }

    public function checkout(Request $request)
    {

        $cart = $request->session()->get('cart', []);

        /**
         * NOTE: Handled a response if the user tries checkout without adding anything to the cart
         */
        if (empty($cart)) {
            return response()->json(['ok' => false, 'message' => 'Your cart is empty']);
        }

        $total = 0;

        /**
         * NOTE: Fetching the Product Id's form the cart, then picking up the products from the database
         * and calculating the total price.
         * Making a new array with the product id and the price. So we can assign the products to the order with
         * pivot columns like quantity, price, etc.
         */
        $orderProducts = [];
        foreach ($cart as $pid) {
            $product = Product::find($pid);
            $total += $product->getRawOriginal('price') ?? 0;

            $orderProducts[$product->id] = [
                'unit_price' => $product->getRawOriginal('price') ?? 0,
            ];
        }

        DB::beginTransaction();

        $order = new Order();

        /**
         * NOTE: The user_id should be retrieved from the logged in user, EG: $request->user()->id
         */
        $order->user_id = $request->input('user_id');
        $order->items = json_encode($cart);
        $order->total = $total;
        $order->status = 'new';
        $order->payment_status = 'pending';
        $order->save();

        /**
         * NOTE: Generated a many-to-many relationship between the order and the product.
         * The pivot table allows us to store additional information like quantity, price, etc at the
         * time of purchase.
         */
        $order->products()->attach($orderProducts);

        /**
         * NOTE: Moved commit above the dispatch, because the dispatch is a job and it will be processed later.
         */
        DB::commit();

        /**
         * NOTE: It's better to pass only the order ID to the job instead of the whole model object.
         * Passing full objects can lead to serialization issues, unnecessary memory usage,
         * and can cause problems if the object changes before the job is processed.
         */
        ChargePaymentJob::dispatch($order->id)->onQueue('default');

        $request->session()->forget('cart');

        return response()->json(['ok' => true, 'order_id' => $order->id]);
    }
}
