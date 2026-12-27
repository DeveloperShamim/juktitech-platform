<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

/**
 * Connection details for the mailbox shown in Admin > Inbox (info@juktitech.com).
 * Kept in the settings table under the "inbox" group. The password is stored
 * encrypted with the app key and is never sent back to the browser.
 */
final class InboxSettings
{
    public const DEFAULTS = [
        'address' => 'info@juktitech.com',
        'from_name' => 'Jukti Tech',
        'imap_host' => 'imap.hostinger.com',
        'imap_port' => 993,
        'smtp_host' => 'smtp.hostinger.com',
        'smtp_port' => 465,
        'signature' => '',
    ];

    /** @return array<string, mixed> every field except the password */
    public static function all(): array
    {
        $values = [];
        foreach (self::DEFAULTS as $field => $default) {
            $stored = Setting::query()->where('key', "inbox.$field")->value('value');
            $values[$field] = ($stored === null || $stored === '') ? $default : $stored;
        }

        $values['imap_port'] = (int) $values['imap_port'];
        $values['smtp_port'] = (int) $values['smtp_port'];

        return $values;
    }

    public static function get(string $field): mixed
    {
        return self::all()[$field] ?? null;
    }

    public static function hasPassword(): bool
    {
        return self::password() !== null;
    }

    public static function password(): ?string
    {
        $stored = Setting::query()->where('key', 'inbox.password')->value('value');
        if (! is_string($stored) || $stored === '') {
            return null;
        }

        try {
            return Crypt::decryptString($stored);
        } catch (DecryptException) {
            // The app key changed since the password was saved: it has to be typed again.
            return null;
        }
    }

    public static function configured(): bool
    {
        return filled(self::get('address')) && self::hasPassword();
    }

    /** @param array<string, mixed> $values */
    public static function save(array $values, ?string $password = null, bool $forgetPassword = false): void
    {
        foreach (array_keys(self::DEFAULTS) as $field) {
            if (array_key_exists($field, $values)) {
                $value = is_string($values[$field]) ? trim($values[$field]) : $values[$field];
                self::put($field, $value === '' ? null : $value);
            }
        }

        if ($forgetPassword) {
            self::put('password', null);
        } elseif ($password !== null && $password !== '') {
            self::put('password', Crypt::encryptString($password));
        }

        Cache::forget(Setting::CACHE_KEY);
    }

    private static function put(string $field, mixed $value): void
    {
        Setting::updateOrCreate(
            ['key' => "inbox.$field"],
            ['group' => 'inbox', 'value' => $value, 'is_translatable' => false],
        );
    }
}
