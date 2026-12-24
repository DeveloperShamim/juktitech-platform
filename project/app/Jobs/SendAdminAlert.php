<?php

namespace App\Jobs;

use App\Services\AdminAlerts;
use Illuminate\Foundation\Bus\Dispatchable;

/** Runs right after the HTTP response is sent, so the visitor never waits for an alert. */
class SendAdminAlert
{
    use Dispatchable;

    /** @param  list<string>  $lines */
    public function __construct(
        public string $subject,
        public array $lines,
        public ?string $link = null,
    ) {}

    public function handle(AdminAlerts $alerts): void
    {
        $alerts->send($this->subject, $this->lines, $this->link);
    }
}
