<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Faq;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\PricingPackage;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Support\DemoContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Loads the website's starting content into the database in Bangla and English.
 *
 * The text comes from App\Support\DemoContent (English) and lang/bn.json (Bangla).
 * It runs only on an empty database, so it never overwrites anything edited
 * in the admin panel. Placeholder items keep their "Sample" label.
 */
class WebsiteContentSeeder extends Seeder
{
    /** @var array<string, array<string, mixed>> locale => DemoContent method results */
    private array $content = [];

    public function run(): void
    {
        if (Product::query()->withTrashed()->exists()) {
            $this->command?->info('Website content already exists. Nothing was changed.');

            return;
        }

        $this->loadBothLanguages();

        DB::transaction(function () {
            $categories = $this->seedProductCategories();
            $this->seedProducts($categories);
            $this->seedPackages();
            $this->seedServices();
            $this->seedPortfolio();
            $this->seedFaqs();
            $this->seedSettings();
        });
    }

    private function loadBothLanguages(): void
    {
        $original = app()->getLocale();

        foreach (array_keys(config('site.locales')) as $locale) {
            app()->setLocale($locale);
            $this->content[$locale] = [
                'categories' => DemoContent::categories(),
                'products' => DemoContent::products(),
                'product' => collect(DemoContent::products())->mapWithKeys(fn ($p) => [$p['slug'] => DemoContent::product($p['slug'])])->all(),
                'packages' => DemoContent::packages(),
                'comparison' => DemoContent::comparison(),
                'rules' => DemoContent::pricingRules(),
                'services' => DemoContent::services(),
                'portfolio' => DemoContent::portfolio(),
                'faqs' => DemoContent::faqs(),
                'campaign' => DemoContent::campaign(),
            ];
        }

        app()->setLocale($original);
    }

    /** Pull the same field out of each language's copy: ['bn' => ..., 'en' => ...]. */
    private function both(callable $pick): array
    {
        return collect($this->content)->map(fn ($content) => $pick($content))->all();
    }

    private function seedProductCategories(): array
    {
        $ids = [];
        foreach ($this->content['en']['categories'] as $i => $category) {
            $ids[$category['slug']] = ProductCategory::create([
                'slug' => $category['slug'],
                'name' => $this->both(fn ($c) => $c['categories'][$i]['name']),
                'sort_order' => $i + 1,
            ])->id;
        }

        return $ids;
    }

    private function seedProducts(array $categories): void
    {
        foreach ($this->content['en']['products'] as $i => $p) {
            $slug = $p['slug'];
            $isReal = ! $p['sample'];

            $product = Product::create([
                'category_id' => $categories[$p['category']] ?? null,
                'slug' => $slug,
                'name' => $this->both(fn ($c) => $c['products'][$i]['name']),
                'short_description' => $this->both(fn ($c) => $c['products'][$i]['short']),
                'description' => $isReal ? $this->both(fn ($c) => $c['product'][$slug]['intro']) : null,
                'thumbnail' => $p['image'] ?? null,
                'thumbnail_small' => $p['image_small'] ?? null,
                'mock' => $p['mock'],
                'demo_url' => $p['demo_url'],
                'admin_demo_url' => $p['admin_demo_url'] ?? null,
                'starting_price' => $p['starting_price'],
                'tech_info' => $isReal ? $this->both(fn ($c) => $c['product'][$slug]['tech']) : null,
                'tags' => $this->both(fn ($c) => $c['products'][$i]['tags']),
                'status' => $isReal ? ProductStatus::Published : ProductStatus::Draft,
                'is_featured' => $p['featured'],
                'is_sample' => $p['sample'],
                'sort_order' => $i + 1,
            ]);

            if (! $isReal) {
                continue;
            }

            $detail = $this->content['en']['product'][$slug];

            foreach ($detail['screenshots'] as $j => $shot) {
                $product->images()->create([
                    'path' => $shot['src'], 'path_small' => $shot['small'], 'kind' => 'desktop',
                    'label' => $this->both(fn ($c) => $c['product'][$slug]['screenshots'][$j]['label']),
                    'width' => 1600, 'height' => 1000, 'sort_order' => $j + 1,
                ]);
            }
            foreach ($detail['mobile_screenshots'] as $j => $shot) {
                $product->images()->create([
                    'path' => $shot['src'], 'kind' => 'mobile',
                    'label' => $this->both(fn ($c) => $c['product'][$slug]['mobile_screenshots'][$j]['label']),
                    'width' => 585, 'height' => 1266, 'sort_order' => $j + 1,
                ]);
            }
            foreach ($detail['features'] as $j => $feature) {
                $product->features()->create([
                    'kind' => 'feature', 'icon' => $feature['icon'], 'sort_order' => $j + 1,
                    'title' => $this->both(fn ($c) => $c['product'][$slug]['features'][$j]['title']),
                    'description' => $this->both(fn ($c) => $c['product'][$slug]['features'][$j]['text']),
                ]);
            }
            foreach ($detail['benefits'] as $j => $benefit) {
                $product->features()->create([
                    'kind' => 'benefit', 'sort_order' => $j + 1,
                    'title' => $this->both(fn ($c) => $c['product'][$slug]['benefits'][$j]),
                ]);
            }
        }
    }

    private function seedPackages(): void
    {
        $productId = Product::where('slug', 'ecommerce-software')->value('id');

        foreach ($this->content['en']['packages'] as $i => $pkg) {
            $package = PricingPackage::create([
                'product_id' => $productId,
                'slug' => $pkg['slug'],
                'name' => $this->both(fn ($c) => $c['packages'][$i]['name']),
                'summary' => $this->both(fn ($c) => $c['packages'][$i]['summary']),
                'inherits' => isset($pkg['inherits']) ? $this->both(fn ($c) => $c['packages'][$i]['inherits']) : null,
                'price' => $pkg['price'],
                'is_highlighted' => $pkg['highlighted'],
                'sort_order' => $i + 1,
            ]);

            $order = 0;
            foreach (['included' => true, 'excluded' => false] as $list => $included) {
                foreach ($pkg[$list] as $j => $label) {
                    $package->items()->create([
                        'is_included' => $included,
                        'sort_order' => ++$order,
                        'label' => $this->both(fn ($c) => $c['packages'][$i][$list][$j]),
                    ]);
                }
            }
        }
    }

    private function seedServices(): void
    {
        foreach ($this->content['en']['services'] as $i => $service) {
            Service::create([
                'slug' => $service['slug'],
                'icon' => $service['icon'],
                'title' => $this->both(fn ($c) => $c['services'][$i]['name']),
                'summary' => $this->both(fn ($c) => $c['services'][$i]['summary']),
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function seedPortfolio(): void
    {
        $categories = [];

        foreach ($this->content['en']['portfolio'] as $i => $item) {
            $categoryName = $item['category_name'];
            $categories[$categoryName] ??= PortfolioCategory::create([
                'slug' => Str::slug($categoryName),
                'name' => $this->both(fn ($c) => $c['portfolio'][$i]['category_name']),
                'sort_order' => count($categories) + 1,
            ])->id;

            PortfolioItem::create([
                'category_id' => $categories[$categoryName],
                'slug' => Str::slug($item['title']).($item['sample'] ? '-'.($i + 1) : ''),
                'title' => $this->both(fn ($c) => $c['portfolio'][$i]['title']),
                'description' => $this->both(fn ($c) => $c['portfolio'][$i]['text']),
                'image' => $item['image'] ?? null,
                'image_small' => $item['image_small'] ?? null,
                'mock' => $item['mock'],
                'technologies' => $this->both(fn ($c) => $c['portfolio'][$i]['tech']),
                'project_url' => $item['url'],
                'is_sample' => $item['sample'],
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function seedFaqs(): void
    {
        foreach ($this->content['en']['faqs'] as $i => $faq) {
            Faq::create([
                'group' => 'general', 'sort_order' => $i + 1,
                'question' => $this->both(fn ($c) => $c['faqs'][$i]['q']),
                'answer' => $this->both(fn ($c) => $c['faqs'][$i]['a']),
            ]);
        }

        foreach ($this->content['en']['campaign']['faqs'] as $i => $faq) {
            Faq::create([
                'group' => 'campaign', 'sort_order' => $i + 1,
                'question' => $this->both(fn ($c) => $c['campaign']['faqs'][$i]['q']),
                'answer' => $this->both(fn ($c) => $c['campaign']['faqs'][$i]['a']),
            ]);
        }
    }

    private function seedSettings(): void
    {
        $bilingual = [
            'pricing.comparison' => ['pricing', fn ($c) => $c['comparison']],
            'pricing.rules' => ['pricing', fn ($c) => $c['rules']],
            'campaign.included' => ['campaign', fn ($c) => $c['campaign']['included']],
            'campaign.excluded' => ['campaign', fn ($c) => $c['campaign']['excluded']],
            'campaign.eligibility' => ['campaign', fn ($c) => $c['campaign']['eligibility']],
            'campaign.steps' => ['campaign', fn ($c) => $c['campaign']['steps']],
            'campaign.notes' => ['campaign', fn ($c) => $c['campaign']['notes']],
            'campaign.business_types' => ['campaign', fn ($c) => $c['campaign']['business_types']],
        ];

        foreach ($bilingual as $key => [$group, $pick]) {
            Setting::create(['group' => $group, 'key' => $key, 'is_translatable' => true, 'value' => $this->both($pick)]);
        }

        // Plain settings start from the current .env values, then are edited in Admin > Settings.
        foreach ([
            'general.demo_url' => config('site.demo_url'),
            'contact.phone' => config('site.contact.phone'),
            'contact.email' => config('site.contact.email'),
            'contact.whatsapp' => config('site.contact.whatsapp'),
            'contact.address' => config('site.contact.address'),
            'social.facebook' => config('site.social.facebook'),
            'social.linkedin' => config('site.social.linkedin'),
            'social.youtube' => config('site.social.youtube'),
        ] as $key => $value) {
            Setting::create(['group' => Str::before($key, '.'), 'key' => $key, 'value' => $value]);
        }
    }
}
