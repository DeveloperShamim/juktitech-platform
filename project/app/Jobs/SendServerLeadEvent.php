<?php

namespace App\Jobs;

use App\Services\ServerTracking;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Runs right after the HTTP response is sent: forwards a Lead conversion to
 * Meta Conversions API and GA4 Measurement Protocol.
 */
class SendServerLeadEvent
{
    use Dispatchable;

    public function __construct(
        public string $eventId,
        public array $lead,
        public array $context,
    ) {}

    public function handle(ServerTracking $tracking): void
    {
        $tracking->sendLead($this->eventId, $this->lead, $this->context);
    }
}
