<?php

namespace App\Jobs;

use App\Services\ServerTracking;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Runs immediately after the HTTP response is flushed (no queue worker needed):
 * forwards a single browser-deduplicated event to Meta Conversions API.
 */
class SendServerMetaEvent
{
    use Dispatchable;

    public function __construct(public array $event) {}

    public function handle(ServerTracking $tracking): void
    {
        $tracking->sendMeta([$this->event]);
    }
}
