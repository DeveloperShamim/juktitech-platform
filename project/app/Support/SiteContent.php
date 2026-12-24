<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\FeaturedProject;
use App\Models\PortfolioItem;
use App\Models\PricingPackage;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TechStackItem;
use Illuminate\Support\Facades\Cache;

/**
 * Website content read from the database, in the visitor's language.
 *
 * Each method returns plain arrays in the same shape the Blade views were
 * designed with, so pages look the same whether content comes from here or
 * from the original demo data. Results are cached per language; any change
 * to a content model clears the cache (see App\Models\Concerns\ClearsSiteContentCache).
 */
class SiteContent
{
    public const VERSION_KEY = 'site-content-version';

    public static function categories(): array
    {
        return self::remember('categories', fn () => ProductCategory::query()
            ->where('is_active', true)->orderBy('sort_order')->get()
            ->map(fn (ProductCategory $c) => ['slug' => $c->slug, 'name' => $c->name])
            ->all());
    }

    public static function products(): array
    {
        return self::remember('products', fn () => Product::query()
            ->with('category')->published()->orderBy('sort_order')->get()
            ->map(fn (Product $p) => self::productCard($p))
            ->all());
    }

    public static function product(string $slug): ?array
    {
        return self::remember("product.$slug", function () use ($slug) {
            $product = Product::query()->published()->where('slug', $slug)
                ->with(['category', 'images', 'features'])->first();

            if (! $product) {
                return null;
            }

            $desktop = $product->images->where('kind', 'desktop')->values();
            $mobile = $product->images->where('kind', 'mobile')->values();

            return self::productCard($product) + [
                'admin_demo_url' => $product->admin_demo_url ?: null,
                'screenshots' => $desktop->map(fn ($i) => ['label' => $i->label, 'src' => $i->path, 'small' => $i->path_small ?: $i->path])->all(),
                'mobile_screenshots' => $mobile->map(fn ($i) => ['label' => $i->label, 'src' => $i->path])->all(),
                'intro' => $product->description ?: $product->short_description,
                'features' => $product->features->where('kind', 'feature')->values()
                    ->map(fn ($f) => ['icon' => $f->icon ?: 'check', 'title' => $f->title, 'text' => $f->description])->all(),
                'benefits' => $product->features->where('kind', 'benefit')->pluck('title')->values()->all(),
                // Skip the seeded "set this in admin" placeholder so it never shows to buyers.
                'tech' => array_filter(
                    (array) ($product->tech_info ?: []),
                    fn ($value) => filled($value) && $value !== 'Shown here once configured in admin'
                ),
                'faqs' => array_slice(self::faqs(), 0, 4),
            ];
        });
    }

    public static function packages(): array
    {
        return self::remember('packages', fn () => PricingPackage::query()
            ->where('is_visible', true)->with('items')->orderBy('sort_order')->get()
            ->map(fn (PricingPackage $p) => array_filter([
                'slug' => $p->slug,
                'name' => $p->name,
                'price' => $p->price,
                'summary' => $p->summary,
                'highlighted' => $p->is_highlighted,
                'inherits' => $p->inherits ?: null,
                'included' => $p->items->where('is_included', true)->pluck('label')->values()->all(),
                'excluded' => $p->items->where('is_included', false)->pluck('label')->values()->all(),
            ], fn ($value, $key) => $key !== 'inherits' || $value !== null, ARRAY_FILTER_USE_BOTH))
            ->all());
    }

    public static function comparison(): array
    {
        return Setting::get('pricing.comparison', []);
    }

    public static function pricingRules(): array
    {
        return Setting::get('pricing.rules', []);
    }

    public static function services(): array
    {
        return self::remember('services', fn () => Service::query()
            ->where('is_published', true)->orderBy('sort_order')->get()
            ->map(fn (Service $s) => ['slug' => $s->slug, 'icon' => $s->icon ?: 'layers', 'name' => $s->title, 'summary' => $s->summary])
            ->all());
    }

    /** Stacked project cards on the homepage and the Portfolio page. */
    public static function showcase(): array
    {
        return self::remember('showcase', fn () => FeaturedProject::query()
            ->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (FeaturedProject $p) => [
                'slug' => $p->slug,
                'name' => $p->name,
                'type' => $p->type,
                'kind' => __(FeaturedProject::TYPES[$p->type] ?? FeaturedProject::TYPES['client']),
                'strip' => $p->industry,
                'sector' => $p->industry,
                'headline' => $p->headline,
                'summary' => $p->summary,
                'stats' => array_values(array_filter([
                    [$p->stat1_label, $p->stat1_value],
                    [$p->stat2_label, $p->stat2_value],
                ], fn (array $stat) => filled($stat[0]) || filled($stat[1]))),
                'url' => $p->url ?: '#',
                'admin_url' => ($p->type === 'product' && filled($p->url))
                    ? ($p->admin_url ?? rtrim($p->url, '/').'/admin')
                    : null,
                'color' => $p->color ?: '#ffe5d5',
                'image' => $p->image,
                'image_small' => $p->image ? self::smallVariant($p->image) : null,
            ])->all());
    }

    /** Tools and integrations in the homepage logo strip. */
    public static function stack(): array
    {
        return self::remember('stack', fn () => TechStackItem::query()
            ->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (TechStackItem $t) => ['name' => $t->name, 'icon' => $t->icon])
            ->all());
    }

    public static function portfolio(): array
    {
        return self::remember('portfolio', fn () => PortfolioItem::query()
            ->where('is_published', true)->with('category')->orderBy('sort_order')->get()
            ->map(fn (PortfolioItem $p) => self::withoutEmptyImage([
                'title' => $p->title,
                'category_name' => $p->category?->name,
                'mock' => $p->mock,
                'image' => $p->image,
                'image_small' => $p->image_small ?: $p->image,
                'text' => $p->description,
                'tech' => $p->technologies ?: [],
                'url' => $p->project_url,
                'sample' => $p->is_sample,
            ]))
            ->all());
    }

    public static function faqs(string $group = 'general'): array
    {
        return self::remember("faqs.$group", fn () => Faq::query()
            ->where('group', $group)->where('is_active', true)->orderBy('sort_order')->get()
            ->map(fn (Faq $f) => ['q' => $f->question, 'a' => $f->answer])
            ->all());
    }

    public static function campaign(): array
    {
        return [
            'included' => Setting::get('campaign.included', []),
            'excluded' => Setting::get('campaign.excluded', []),
            'eligibility' => Setting::get('campaign.eligibility', []),
            'steps' => Setting::get('campaign.steps', []),
            'notes' => Setting::get('campaign.notes', []),
            'business_types' => Setting::get('campaign.business_types', []),
            'faqs' => self::faqs('campaign'),
        ];
    }

    /** Called whenever content changes, so every page shows the new version. */
    public static function flush(): void
    {
        Cache::forever(self::VERSION_KEY, (int) Cache::get(self::VERSION_KEY, 0) + 1);
        Cache::forget(Setting::CACHE_KEY);
    }

    private static function productCard(Product $p): array
    {
        return self::withoutEmptyImage([
            'slug' => $p->slug,
            'name' => $p->name,
            'category' => $p->category?->slug,
            'category_name' => $p->category?->name,
            'mock' => $p->mock,
            'image' => $p->thumbnail,
            'image_small' => $p->thumbnail_small ?: $p->thumbnail,
            'short' => $p->short_description,
            'starting_price' => $p->starting_price,
            'demo_url' => $p->demo_url,
            'featured' => $p->is_featured,
            'sample' => $p->is_sample,
            'tags' => $p->tags ?: [],
        ]);
    }

    /** Bundled screenshots have a "-sm" copy; uploaded images are used as they are. */
    private static function smallVariant(string $path): string
    {
        $small = preg_replace('/(\.[a-z0-9]+)$/i', '-sm$1', $path);

        return $small && is_file(public_path($small)) ? $small : $path;
    }

    /** Leave out image keys when there is no image, so the views show the illustration instead. */
    private static function withoutEmptyImage(array $item): array
    {
        return $item['image'] ? $item : array_diff_key($item, ['image' => 1, 'image_small' => 1]);
    }

    private static function remember(string $key, \Closure $callback): mixed
    {
        $version = (int) Cache::get(self::VERSION_KEY, 0);

        return Cache::remember("site-content.v$version.".app()->getLocale().".$key", now()->addDay(), $callback);
    }
}
