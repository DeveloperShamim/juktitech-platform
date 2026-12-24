<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\HtmlString;

/**
 * Homepage text edited from Admin > Homepage.
 *
 * Every field has a built-in English default (translated to Bangla through lang/bn.json).
 * The admin can override a field per language; an empty override falls back to the default.
 * Words wrapped in *asterisks* inside a headline are shown in the orange italic accent style.
 * Overrides are stored in one setting, "home.texts", as ['field' => ['en' => ..., 'bn' => ...]].
 */
class HomeText
{
    public const SETTING_KEY = 'home.texts';

    /**
     * Admin form layout: section title => [field key => [label, English default, type]].
     * Types: line (one line), text (paragraph), number (same in every language), list (comma separated).
     *
     * @return array<string, array<string, array{0: string, 1: string, 2: string}>>
     */
    public static function sections(): array
    {
        return [
            'Hero (top of the page)' => [
                'hero.eyebrow' => ['Small line above the headline', 'Web & software development agency in Bangladesh', 'line'],
                'hero.headline' => ['Headline', 'Launch Your Online Store in Just *Days, Not Months*', 'line'],
                'hero.text' => ['Paragraph', 'From ready-to-launch e-commerce platforms to custom business software, Jukti Tech designs, builds and supports the technology your business runs on.', 'text'],
                'hero.stat1_number' => ['Stat 1 number', '2', 'number'],
                'hero.stat1_label' => ['Stat 1 label', 'ready-made store platforms', 'line'],
                'hero.stat2_number' => ['Stat 2 number', '2', 'number'],
                'hero.stat2_label' => ['Stat 2 label', 'client brands live', 'line'],
                'hero.stat3_label' => ['Stat 3 label (with globe icon)', 'Bangla & English', 'line'],
            ],
            'Tools strip' => [
                'stack.title' => ['Title above the logos', 'Built with proven tools and local integrations', 'line'],
            ],
            'Selected work (project cards)' => [
                'work.eyebrow' => ['Small label', 'Selected work', 'line'],
                'work.title' => ['Heading', 'Ready-made websites and *real* client stores', 'line'],
                'work.text' => ['Text beside the heading', 'Vantor and Ghorer Bazar are ready-made websites you can buy and launch as your own. UnilifeBD and Vant Bangladesh are client stores we built. All four are online now.', 'text'],
            ],
            'Services' => [
                'services.eyebrow' => ['Small label', 'What we do', 'line'],
                'services.title' => ['Heading', 'Everything you need to *launch* and grow online', 'line'],
            ],
            'How we work' => [
                'process.eyebrow' => ['Small label', 'How we work', 'line'],
                'process.title' => ['Heading', 'A clear process, from first call to *launch day*', 'line'],
                'process.text' => ['Text under the heading', 'You always know what is being built, what it costs and when it will be ready.', 'text'],
                'process.step1_title' => ['Step 1 title', 'Discover & plan', 'line'],
                'process.step1_text' => ['Step 1 text', 'We learn how your business works and agree on goals, features, price and timeline in writing.', 'text'],
                'process.step1_gets' => ['Step 1 "You get" tags', 'Written scope, Fixed quote', 'list'],
                'process.step2_title' => ['Step 2 title', 'Design', 'line'],
                'process.step2_text' => ['Step 2 text', 'Clean, mobile-first layouts in your brand colours, reviewed with you before any code is written.', 'text'],
                'process.step2_gets' => ['Step 2 "You get" tags', 'Page designs, Your feedback round', 'list'],
                'process.step3_title' => ['Step 3 title', 'Build & integrate', 'line'],
                'process.step3_text' => ['Step 3 text', 'We develop the site or software and connect payments, couriers, SMS and the tools you use.', 'text'],
                'process.step3_gets' => ['Step 3 "You get" tags', 'Working staging site, Payment & courier setup', 'list'],
                'process.step4_title' => ['Step 4 title', 'Launch & support', 'line'],
                'process.step4_text' => ['Step 4 text', 'We test everything, go live on your domain, hand over the admin and stay available for support.', 'text'],
                'process.step4_gets' => ['Step 4 "You get" tags', 'Live website, Admin training', 'list'],
            ],
            'Ready-made products' => [
                'products.eyebrow' => ['Small label', 'Ready-made products', 'line'],
                'products.title' => ['Heading', 'Launch in days, *not months*', 'line'],
                'products.text' => ['Text under the heading', 'Proven products you can install on your own hosting and customize as your business grows.', 'text'],
            ],
            'Why Jukti Tech' => [
                'why.eyebrow' => ['Small label', 'Why Jukti Tech', 'line'],
                'why.title' => ['Heading', 'Benefits that make the work *easy*', 'line'],
                'why.big_title' => ['Large box title', 'Built for selling in Bangladesh', 'line'],
                'why.big_text' => ['Large box text', 'Bangla and English storefronts, cash on delivery, local payment gateways and courier integrations come ready, not as expensive extras.', 'text'],
                'why.big_chips' => ['Large box tags', 'bKash, Nagad, Rocket, Cash on delivery, Courier APIs, SMS alerts', 'list'],
                'why.card1_title' => ['Card 1 title', 'Fixed, transparent pricing', 'line'],
                'why.card1_text' => ['Card 1 text', 'A written quote before work starts. No surprise bills.', 'text'],
                'why.card2_title' => ['Card 2 title', 'You own the code', 'line'],
                'why.card2_text' => ['Card 2 text', 'Full source code and admin access are handed over to you.', 'text'],
                'why.card3_title' => ['Card 3 title', 'Mobile-first and fast', 'line'],
                'why.card3_text' => ['Card 3 text', 'Most of your customers shop on phones, so every page is designed for small screens first.', 'text'],
                'why.card4_title' => ['Card 4 title', 'Easy to manage', 'line'],
                'why.card4_text' => ['Card 4 text', 'Update products, prices, banners and orders yourself from a simple dashboard.', 'text'],
                'why.card5_title' => ['Card 5 title', 'Support after launch', 'line'],
                'why.card5_text' => ['Card 5 text', 'We stay reachable on phone and WhatsApp after your site goes live.', 'text'],
            ],
            'Pricing' => [
                'pricing.eyebrow' => ['Small label', 'Pricing', 'line'],
                'pricing.title' => ['Heading', 'Simple packages, *clear* prices', 'line'],
                'pricing.text' => ['Text under the heading', 'One-time prices. Domain, hosting and third-party service charges are separate.', 'text'],
            ],
            'FAQ' => [
                'faq.eyebrow' => ['Small label', 'FAQ', 'line'],
                'faq.title' => ['Heading', 'Questions, *answered*', 'line'],
                'faq.text' => ['Text under the heading', 'The details customers ask about most before getting started.', 'text'],
            ],
        ];
    }

    /** @return array<string, array{0: string, 1: string, 2: string}> */
    public static function fields(): array
    {
        return array_merge(...array_values(self::sections()));
    }

    /** The text for a field in the current language: the admin's override, or the translated default. */
    public static function get(string $key): string
    {
        $field = self::fields()[$key] ?? null;
        if ($field === null) {
            return '';
        }

        $overrides = Setting::get(self::SETTING_KEY, []);
        $value = $overrides[$key] ?? null;

        if ($field[2] === 'number') {
            $value = is_array($value) ? ($value['en'] ?? null) : $value;

            return filled($value) ? (string) $value : $field[1];
        }

        $value = is_array($value) ? ($value[app()->getLocale()] ?? null) : null;

        return filled($value) ? (string) $value : __($field[1]);
    }

    /** Headline with *accent* words wrapped in the brand accent style; newline breaks cleanly into lines. Safe to print unescaped. */
    public static function rich(string $key): HtmlString
    {
        $html = preg_replace('/\*(.+?)\*/u', '<span class="accent">$1</span>', e(self::get($key)));
        $html = str_replace("\n", ' <br>', $html);

        return new HtmlString($html);
    }

    /** @return list<string> */
    public static function list(string $key): array
    {
        return array_values(array_filter(array_map('trim', explode(',', self::get($key))), 'strlen'));
    }

    /** The stored override for the admin form (empty when the default is used). */
    public static function override(string $key, string $locale): string
    {
        $value = Setting::query()->where('key', self::SETTING_KEY)->value('value');
        $value = is_array($value) ? ($value[$key] ?? null) : null;

        return (string) (is_array($value) ? ($value[$locale] ?? '') : '');
    }

    /** The built-in default for the admin form placeholder. */
    public static function fallback(string $key, string $locale): string
    {
        $field = self::fields()[$key];

        return $field[2] === 'number' ? $field[1] : __($field[1], [], $locale);
    }
}
