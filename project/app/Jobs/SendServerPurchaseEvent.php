<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\ServerTracking;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Runs right after the HTTP response is sent: forwards a Buy Now Purchase
 * conversion to Meta Conversions API and GA4 Measurement Protocol.
 */
class SendServerPurchaseEvent
{
    use Dispatchable;

    public function __construct(
        public int $orderId,
        public array $context,
    ) {}

    public function handle(ServerTracking $tracking): void
    {
        $order = Order::query()->with(['customer', 'items'])->find($this->orderId);
        if (! $order) {
            return;
        }

        $tracking->sendPurchase($order, $this->context);
    }
}
