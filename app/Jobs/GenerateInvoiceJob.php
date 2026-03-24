<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 5;

    /**
     * NOTE: Introduced the $order property to hold the Order instance.
     * It's better to have a public/private property in case if we have multiple functions
     * that need the order object, we don't need to pass it as an argument every time.
     */
    public $order;

    public function __construct(public int $orderId) {
        $this->order = Order::find($this->orderId);
    }

    public function handle(): void
    {

        /**
         * NOTE: Calling products attribute on the Order model to get the associated products.
         */
        $items = $this->order->products;
//        $items = json_decode($order->items, true) ?? [];
        $lines = [];

        foreach ($items as $item) {
//            $p = Product::find($item['id'] ?? null);
//            $lines[] = [
//                'name' => $p?->name,
//                'price' => $p?->price,
//            ];

            /**
             * NOTE: Using the pivot columns to get the unit price.
             */
            $lines[] = [
                'name' => $item->name,
                'price' => $item->pivot->unit_price,
            ];
        }

        // pretend invoice generation
        $this->order->status = 'invoiced';
        $this->order->save();
    }
}
