<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::query()->get()->keyBy('key');

        return view('admin.settings.index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_whatsapp' => ['nullable', 'string', 'max:50'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'general_demo_url' => ['nullable', 'url', 'max:255'],
            'logo_dark' => ImageUpload::ICON_RULES,
            'logo_light' => ImageUpload::ICON_RULES,
            'favicon' => ImageUpload::ICON_RULES,
            'remove_logo_dark' => ['nullable', 'boolean'],
            'remove_logo_light' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
        ]);

        $map = [
            'contact.phone' => $validated['contact_phone'] ?? null,
            'contact.email' => $validated['contact_email'] ?? null,
            'contact.whatsapp' => $validated['contact_whatsapp'] ?? null,
            'contact.address' => $validated['contact_address'] ?? null,
            'social.facebook' => $validated['social_facebook'] ?? null,
            'social.linkedin' => $validated['social_linkedin'] ?? null,
            'social.youtube' => $validated['social_youtube'] ?? null,
            'general.demo_url' => $validated['general_demo_url'] ?? null,
        ];

        foreach ($map as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => Str::before($key, '.'),
                    'value' => $value,
                ]
            );
        }

        // Logo and favicon uploads. An empty value means the bundled Jukti Tech logo is used.
        foreach (['logo_dark', 'logo_light', 'favicon'] as $field) {
            $key = "brand.$field";
            $current = Setting::query()->where('key', $key)->value('value');
            $path = ImageUpload::replace($request->file($field), is_string($current) ? $current : null, 'brand', $request->boolean("remove_$field"));

            if ($path !== $current) {
                Setting::updateOrCreate(['key' => $key], ['group' => 'brand', 'value' => $path]);
            }
        }

        ActivityLog::record('settings.update', 'Updated site contact and identity settings');

        return redirect()->route('admin.settings.index')->with('success', 'Site settings updated successfully.');
    }
}
