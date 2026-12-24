<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductStatus;
use App\Models\FeaturedProject;
use App\Models\PortfolioItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\TechStackItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Admin screens added with the agency redesign: featured projects, tools strip, homepage text and image uploads. */
class WebsiteContentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('uploads');
    }

    private function contentEditor(): User
    {
        return User::factory()->create()->assignRole('Content Editor');
    }

    private function superAdmin(): User
    {
        return User::factory()->create()->assignRole(User::SUPER_ADMIN);
    }

    /** @return array<string, mixed> */
    private function projectPayload(array $overrides = []): array
    {
        return [
            'name' => 'Shop Nest',
            'slug' => 'shop-nest',
            'type' => 'client',
            'url' => 'https://shopnest.example.com',
            'color' => '#D7E7FF',
            'industry_en' => 'Home Decor',
            'industry_bn' => 'হোম ডেকোর',
            'headline_en' => 'Home decor that sells itself',
            'headline_bn' => 'নিজেই বিক্রি হয় এমন হোম ডেকোর',
            'summary_en' => 'A clean store for home decor.',
            'stat1_label_en' => 'Industry',
            'stat1_value_en' => 'Home decor',
            'sort_order' => 9,
            'is_published' => '1',
            ...$overrides,
        ];
    }

    public function test_starting_project_cards_and_tools_are_in_the_database(): void
    {
        $this->assertSame(4, FeaturedProject::count());
        $this->assertSame(18, TechStackItem::count());
        $this->assertSame('গ্যাজেট স্টোর', FeaturedProject::where('slug', 'vantor')->first()->getTranslation('industry', 'bn'));
    }

    public function test_featured_project_can_be_created_with_a_screenshot_and_shows_on_the_homepage(): void
    {
        $this->actingAs($this->contentEditor())
            ->post('/admin/featured-projects', $this->projectPayload([
                'image' => UploadedFile::fake()->image('shot.png', 1440, 900),
            ]))
            ->assertRedirect('/admin/featured-projects');

        $project = FeaturedProject::where('slug', 'shop-nest')->firstOrFail();
        $this->assertSame('#d7e7ff', $project->color);
        $this->assertStringStartsWith('uploads/projects/', $project->image);
        Storage::disk('uploads')->assertExists(substr($project->image, strlen('uploads/')));

        // Stat 2 was left empty, so its Bangla falls back to English and the card shows one stat.
        $this->assertSame('Home decor', $project->getTranslation('stat1_value', 'bn'));

        $this->get('/en')->assertOk()->assertSee('Shop Nest')->assertSee('Home decor that sells itself')->assertSee('Home Decor');
        $this->get('/')->assertOk()->assertSee('নিজেই বিক্রি হয় এমন হোম ডেকোর')->assertSee('হোম ডেকোর');
    }

    public function test_featured_project_can_be_updated_hidden_and_deleted(): void
    {
        $editor = $this->contentEditor();
        $project = FeaturedProject::where('slug', 'vantbd')->firstOrFail();

        $this->actingAs($editor)->get("/admin/featured-projects/{$project->id}/edit")->assertOk()->assertSee('Vant Bangladesh');

        $this->actingAs($editor)
            ->put("/admin/featured-projects/{$project->id}", $this->projectPayload([
                'name' => 'Vant BD',
                'slug' => 'vantbd',
                'is_published' => '0',
            ]))
            ->assertRedirect('/admin/featured-projects');

        $this->assertFalse($project->fresh()->is_published);
        $this->get('/en')->assertDontSee('Vant BD');

        $this->actingAs($editor)->delete("/admin/featured-projects/{$project->id}")->assertRedirect('/admin/featured-projects');
        $this->assertModelMissing($project);
    }

    public function test_featured_project_validation_rejects_bad_input(): void
    {
        $this->actingAs($this->contentEditor())
            ->post('/admin/featured-projects', $this->projectPayload([
                'slug' => 'vantor',
                'type' => 'other',
                'color' => 'orange',
                'headline_en' => '',
                'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
            ]))
            ->assertSessionHasErrors(['slug', 'type', 'color', 'headline_en', 'image']);
    }

    public function test_tools_strip_items_can_be_managed_with_an_icon(): void
    {
        $editor = $this->contentEditor();

        $this->actingAs($editor)->get('/admin/tech-stack')->assertOk()->assertSee('bKash');

        $this->actingAs($editor)
            ->post('/admin/tech-stack', [
                'name' => 'Upay',
                'icon' => UploadedFile::fake()->image('upay.png', 64, 64),
                'sort_order' => 30,
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/tech-stack');

        $item = TechStackItem::where('name', 'Upay')->firstOrFail();
        $this->assertStringStartsWith('uploads/stack/', $item->icon);
        $this->get('/en')->assertSee('Upay');

        $this->actingAs($editor)
            ->put("/admin/tech-stack/{$item->id}", ['name' => 'Upay', 'remove_icon' => '1', 'sort_order' => 30, 'is_published' => '0'])
            ->assertRedirect('/admin/tech-stack');
        $this->assertNull($item->fresh()->icon);
        Storage::disk('uploads')->assertMissing(substr($item->icon, strlen('uploads/')));
        $this->get('/en')->assertDontSee('Upay');

        $this->actingAs($editor)->delete("/admin/tech-stack/{$item->id}")->assertRedirect('/admin/tech-stack');
        $this->assertModelMissing($item);
    }

    public function test_homepage_text_overrides_show_per_language_and_empty_fields_use_the_default(): void
    {
        $editor = $this->contentEditor();

        $this->actingAs($editor)->get('/admin/homepage')->assertOk()->assertSee('Homepage Text')->assertSee('How we work');

        $this->actingAs($editor)
            ->put('/admin/homepage', [
                'hero__headline_en' => 'Websites that *grow* your shop',
                'hero__headline_bn' => 'আপনার দোকান *বাড়ায়* এমন ওয়েবসাইট',
                'hero__stat1_number' => '12',
                'process__step1_gets_en' => 'Plan, Quote, Timeline',
            ])
            ->assertRedirect('/admin/homepage');

        $this->get('/en')->assertOk()
            ->assertSee('Websites that <span class="accent">grow</span> your shop', false)
            ->assertSee('data-count="12"', false)
            ->assertSee('Timeline')
            // Fields left empty keep the built-in text.
            ->assertSee('Selected work');

        $this->get('/')->assertOk()
            ->assertSee('আপনার দোকান <span class="accent">বাড়ায়</span> এমন ওয়েবসাইট', false)
            ->assertSee('বাছাই করা কাজ');
    }

    public function test_homepage_text_is_escaped(): void
    {
        $this->actingAs($this->contentEditor())
            ->put('/admin/homepage', ['hero__headline_en' => '<script>alert(1)</script> *hi*'])
            ->assertRedirect('/admin/homepage');

        $this->get('/en')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
    }

    public function test_product_thumbnail_and_portfolio_image_can_be_uploaded(): void
    {
        $admin = $this->superAdmin();
        $product = Product::query()->firstOrFail();

        $this->actingAs($admin)
            ->put("/admin/products/{$product->id}", [
                'name_en' => $product->getTranslation('name', 'en'),
                'slug' => $product->slug,
                'status' => ProductStatus::Published->value,
                'thumbnail' => UploadedFile::fake()->image('thumb.webp', 1600, 1000),
            ])
            ->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertStringStartsWith('uploads/products/', $product->thumbnail);
        $this->assertSame($product->thumbnail, $product->thumbnail_small);

        $item = PortfolioItem::query()->firstOrFail();
        $this->actingAs($admin)
            ->put("/admin/portfolio/{$item->id}", [
                'title_en' => $item->getTranslation('title', 'en'),
                'slug' => $item->slug,
                'image' => UploadedFile::fake()->image('project.jpg', 1600, 1000),
            ])
            ->assertRedirect('/admin/portfolio');

        $this->assertStringStartsWith('uploads/portfolio/', $item->fresh()->image);
    }

    public function test_logo_and_favicon_can_be_uploaded_and_removed(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'logo_dark' => UploadedFile::fake()->image('logo.png', 400, 100),
                'favicon' => UploadedFile::fake()->image('icon.png', 64, 64),
            ])
            ->assertRedirect('/admin/settings');

        $logo = Setting::query()->where('key', 'brand.logo_dark')->value('value');
        $this->assertStringStartsWith('uploads/brand/', $logo);
        $this->get('/en')->assertSee($logo)->assertSee(Setting::query()->where('key', 'brand.favicon')->value('value'));

        $this->actingAs($admin)->put('/admin/settings', ['remove_logo_dark' => '1'])->assertRedirect('/admin/settings');
        $this->assertNull(Setting::query()->where('key', 'brand.logo_dark')->value('value'));
        $this->get('/en')->assertSee('images/brand/juktitech-logo-dark.webp');
    }

    public function test_new_admin_screens_render(): void
    {
        $admin = $this->superAdmin();
        $product = Product::query()->firstOrFail();
        $item = TechStackItem::query()->firstOrFail();

        foreach (['/admin/featured-projects', '/admin/featured-projects/create', '/admin/tech-stack/create', "/admin/tech-stack/{$item->id}/edit",
            '/admin/homepage', '/admin/settings', "/admin/products/{$product->id}/edit", '/admin/products/create', '/admin/portfolio/create'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->get('/admin/settings')->assertSee('Logo and Favicon')->assertSee('multipart/form-data', false);
    }

    public function test_sales_staff_cannot_edit_homepage_content(): void
    {
        $sales = User::factory()->create()->assignRole('Sales');

        $this->actingAs($sales)->get('/admin/featured-projects')->assertForbidden();
        $this->actingAs($sales)->get('/admin/tech-stack')->assertForbidden();
        $this->actingAs($sales)->get('/admin/homepage')->assertForbidden();
        $this->actingAs($sales)->put('/admin/homepage', [])->assertForbidden();
    }
}
