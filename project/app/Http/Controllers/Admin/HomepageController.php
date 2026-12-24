<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\HomeText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin > Website > Homepage: headings and text of the homepage sections, in English and Bangla. */
class HomepageController extends Controller
{
    public function edit(): View
    {
        return view('admin.homepage.edit', [
            'sections' => HomeText::sections(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (HomeText::fields() as $key => [, , $type]) {
            $input = self::inputName($key);
            $max = $type === 'text' ? 600 : 200;
            if ($type === 'number') {
                $rules[$input] = ['nullable', 'string', 'max:12'];
            } else {
                $rules["{$input}_en"] = ['nullable', 'string', 'max:'.$max];
                $rules["{$input}_bn"] = ['nullable', 'string', 'max:'.$max];
            }
        }
        $validated = $request->validate($rules);

        $texts = [];
        foreach (HomeText::fields() as $key => [, , $type]) {
            $input = self::inputName($key);
            if ($type === 'number') {
                $value = trim((string) ($validated[$input] ?? ''));
                if ($value !== '') {
                    $texts[$key] = ['en' => $value, 'bn' => $value];
                }

                continue;
            }
            $value = array_filter([
                'en' => trim((string) ($validated["{$input}_en"] ?? '')),
                'bn' => trim((string) ($validated["{$input}_bn"] ?? '')),
            ], 'strlen');
            if ($value) {
                $texts[$key] = $value;
            }
        }

        Setting::updateOrCreate(
            ['key' => HomeText::SETTING_KEY],
            ['group' => 'home', 'value' => $texts, 'is_translatable' => false],
        );

        ActivityLog::record('homepage.update', 'Updated homepage text');

        return redirect()->route('admin.homepage.edit')->with('success', 'Homepage text saved. Empty fields use the built-in text.');
    }

    /** Form field names cannot contain dots: "hero.headline" becomes "hero__headline". */
    public static function inputName(string $key): string
    {
        return str_replace('.', '__', $key);
    }
}
