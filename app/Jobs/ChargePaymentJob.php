<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Jobs\GenerateInvoiceJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ChargePaymentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;     // retry storm

    /**
     * NOTE: changed the value from 0 to 5 seconds, to simulate a real-world scenario.
     * We don't need to keep calling the payment provider for a short time.
     *
     * NOTE: Some payment providers (Stripe) have callback webhooks that notify us of the payment status.
     * We can also use those instead of polling the payment provider.
     */
    public $backoff = 5;    // hammer provider
    public $timeout = 120;  // ties up workers

    /**
     * NOTE: Introduced the $order property to hold the Order instance.
     * This allows us to access the order details in the job handler.
     */
    public $order;

    public function __construct(public $orderId) {
        $this->order = Order::find($this->orderId);
    }

    public function handle(): void
    {

        Log::info('Charging order', ['order' => $this->order->toArray()]);

        // fake provider reference
        $reference = 'PAY-' . time() . '-' . rand(1000, 9999);

        PaymentAttempt::create([
            'order_id' => $this->order->id,
            'provider' => 'mockpay',
            'reference' => $reference,
            'status' => 'success',
            'request_payload' => ['amount' => $this->order->total],
            'response_payload' => ['ok' => true, 'ref' => $reference],
        ]);

        $this->order->payment_reference = $reference;
        $this->order->payment_status = 'paid';
        $this->order->status = 'processing';
        $this->order->save();

        // fan-out
        GenerateInvoiceJob::dispatch($this->order->id)->onQueue('default');
    }
}
