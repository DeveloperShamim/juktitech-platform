<?php

namespace Tests\Feature\Site;

use App\Models\PricingPackage;
use App\Models\Product;
use App\Support\DemoContent;
use App\Support\SiteContent;
use Database\Seeders\WebsiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** The database copy of the website content must match the original design content exactly. */
class DatabaseContentTest extends TestCase
{
    use RefreshDatabase;

    public static function locales(): array
    {
        return ['bangla' => ['bn'], 'english' => ['en']];
    }

    #[DataProvider('locales')]
    public function test_seeded_content_matches_the_original_content(string $locale): void
    {
        app()->setLocale($locale);

        $this->assertSame(DemoContent::categories(), SiteContent::categories());
        $this->assertSame(DemoContent::services(), SiteContent::services());
        $this->assertSame(DemoContent::packages(), SiteContent::packages());
        $this->assertSame(DemoContent::comparison(), SiteContent::comparison());
        $this->assertSame(DemoContent::pricingRules(), SiteContent::pricingRules());
        $this->assertSame(DemoContent::faqs(), SiteContent::faqs());
        $this->assertSame(DemoContent::campaign(), SiteContent::campaign());
        $this->assertEquals(DemoContent::products(), SiteContent::products());
        $this->assertEquals(DemoContent::portfolio(), SiteContent::portfolio());
        $this->assertEquals(DemoContent::product('ecommerce-software'), SiteContent::product('ecommerce-software'));
        // Sample products no longer borrow the e-commerce text on their own page.
        $this->assertSame(DemoContent::products()[1]['short'], SiteContent::product('pos-inventory')['intro']);
        $this->assertSame([], SiteContent::product('pos-inventory')['features']);
    }

    public function test_seeder_never_overwrites_edited_content(): void
    {
        PricingPackage::where('slug', 'starter')->update(['price' => 6000]);

        $this->seed(WebsiteContentSeeder::class);

        $this->assertSame(6000, PricingPackage::where('slug', 'starter')->value('price'));
        $this->assertSame(3, PricingPackage::count());
    }

    public function test_a_price_change_shows_on_the_site_immediately(): void
    {
        $this->get('/en/pricing')->assertSee('৳5,000');

        PricingPackage::where('slug', 'starter')->first()->update(['price' => 6500]);

        $this->get('/en/pricing')->assertSee('৳6,500')->assertDontSee('৳5,000');
    }

    public function test_draft_products_are_hidden_from_the_site(): void
    {
        Product::where('slug', 'pos-inventory')->first()->update(['status' => 'draft']);

        $this->get('/en/products')->assertDontSee('POS &amp; Inventory', false);
        $this->get('/en/products/pos-inventory')->assertNotFound();
    }
}
