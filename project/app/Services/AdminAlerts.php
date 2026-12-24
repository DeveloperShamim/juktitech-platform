<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Tells the team about new orders, leads and messages: by email to ALERT_EMAIL and,
 * when TELEGRAM_BOT_TOKEN and TELEGRAM_CHAT_ID are set, by Telegram. Never throws,
 * so a failed alert can never break a checkout or a form.
 */
class AdminAlerts
{
    /** @param  list<string>  $lines */
    public function send(string $subject, array $lines, ?string $link = null): void
    {
        $body = implode("\n", array_filter([...$lines, $link ? "\nOpen in admin: {$link}" : null]));

        foreach ($this->emails() as $email) {
            try {
                Mail::raw($body, function ($message) use ($email, $subject) {
                    $message->to($email)->subject('[JuktiTech] '.$subject);
                });
            } catch (\Throwable $e) {
                Log::warning('Admin alert email failed: '.$e->getMessage());
            }
        }

        $token = (string) config('services.telegram.bot_token');
        $chatId = (string) config('services.telegram.chat_id');
        if ($token !== '' && $chatId !== '') {
            try {
                Http::timeout(6)->asJson()->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $subject."\n\n".$body,
                    'disable_web_page_preview' => true,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Admin alert Telegram failed: '.$e->getMessage());
            }
        }
    }

    /** @return list<string> */
    private function emails(): array
    {
        return array_values(array_filter(
            array_map('trim', explode(',', (string) config('services.alerts.email'))),
            fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
        ));
    }
}
