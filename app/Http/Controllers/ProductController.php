<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        /**
         * NOTE: Eager load the 'vendor' relationship to prevent N+1 query issues.
         * Pagination is applied (20 products per page) to reduce database load.
         */
        $products = Product::with(['vendor'])->paginate(20);

        foreach ($products as $p) {
            $p->append('computed');
        }

        return response()->json($products);
    }

    public function show($id)
    {

        $product = Product::find($id);

        /**
         * NOTE: Returns a 404 response if the product is not found.
         * This ensures the user sees a 404 page instead of an uncaught exception.
         */
        if (!$product) {
            abort(404, "Product not found");
        }

        return view('product', ['product' => $product, 'title' => $product->name]);
    }
}
