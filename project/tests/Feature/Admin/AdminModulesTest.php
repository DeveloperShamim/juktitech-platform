<?php

namespace Tests\Feature\Admin;

use App\Enums\MessageStatus;
use App\Enums\ProductStatus;
use App\Enums\ReviewStatus;
use App\Enums\SelectionStatus;
use App\Models\CampaignApplication;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\PricingPackage;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        return User::factory()->create(['name' => 'Owner Admin'])->assignRole(User::SUPER_ADMIN);
    }

    private function contentEditor(): User
    {
        return User::factory()->create(['name' => 'Content Editor'])->assignRole('Content Editor');
    }

    private function salesUser(): User
    {
        return User::factory()->create(['name' => 'Sales Person'])->assignRole('Sales');
    }

    /*
    |--------------------------------------------------------------------------
    | Products Module
    |--------------------------------------------------------------------------
    */

    public function test_products_index_renders_and_respects_permissions(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->get('/admin/products');
        $response->assertOk()
            ->assertSee('Products')
            ->assertSee('Add Product');

        $userWithoutPermission = User::factory()->create();
        $this->actingAs($userWithoutPermission)->get('/admin/products')->assertForbidden();
    }

    public function test_product_crud_lifecycle(): void
    {
        $admin = $this->superAdmin();
        $category = ProductCategory::first() ?? ProductCategory::create(['name' => ['en' => 'Standard', 'bn' => 'স্ট্যান্ডার্ড'], 'slug' => 'standard']);

        // Create
        $createPageResponse = $this->actingAs($admin)->get('/admin/products/create');
        $createPageResponse->assertOk()->assertSee('Add Product');

        $storeResponse = $this->actingAs($admin)->post('/admin/products', [
            'name_en' => 'Enterprise POS System',
            'name_bn' => 'এন্টারপ্রাইজ পিওএস সিস্টেম',
            'slug' => 'enterprise-pos-system',
            'category_id' => $category->id,
            'starting_price' => 25000,
            'status' => ProductStatus::Published->value,
            'demo_url' => 'https://demo.juktitech.com/pos',
            'short_description_en' => 'Fast and reliable POS solution.',
            'short_description_bn' => 'দ্রুত ও নির্ভরযোগ্য পিওএস সমাধান।',
            'description_en' => 'Full detailed description here.',
            'description_bn' => 'সম্পূর্ণ বিস্তারিত বিবরণ।',
            'is_featured' => 1,
        ]);

        $storeResponse->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['slug' => 'enterprise-pos-system']);

        $product = Product::where('slug', 'enterprise-pos-system')->firstOrFail();

        // Edit
        $editResponse = $this->actingAs($admin)->get("/admin/products/{$product->id}/edit");
        $editResponse->assertOk()->assertSee('Enterprise POS System');

        // Update
        $updateResponse = $this->actingAs($admin)->put("/admin/products/{$product->id}", [
            'name_en' => 'Enterprise POS System Pro',
            'name_bn' => 'এন্টারপ্রাইজ পিওএস সিস্টেম প্রো',
            'slug' => 'enterprise-pos-system-pro',
            'category_id' => $category->id,
            'starting_price' => 30000,
            'status' => ProductStatus::Published->value,
            'short_description_en' => 'Upgraded POS solution.',
            'is_featured' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['slug' => 'enterprise-pos-system-pro', 'starting_price' => 30000]);

        // Destroy
        $deleteResponse = $this->actingAs($admin)->delete("/admin/products/{$product->id}");
        $deleteResponse->assertRedirect('/admin/products');
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Pricing Module
    |--------------------------------------------------------------------------
    */

    public function test_pricing_index_and_update(): void
    {
        $admin = $this->superAdmin();
        $package = PricingPackage::first();
        $this->assertNotNull($package, 'Pricing package should exist from database seed');

        $response = $this->actingAs($admin)->get('/admin/pricing');
        $response->assertOk()
            ->assertSee('Pricing Packages')
            ->assertSee($package->name);

        $editResponse = $this->actingAs($admin)->get("/admin/pricing/{$package->id}/edit");
        $editResponse->assertOk()
            ->assertSee('Edit Package:')
            ->assertSee($package->name);

        $updateResponse = $this->actingAs($admin)->put("/admin/pricing/{$package->id}", [
            'price' => 18000,
            'compare_price' => 22000,
            'summary_en' => 'Updated package summary.',
            'summary_bn' => 'আপডেট করা প্যাকেজ সারাংশ।',
            'billing_note_en' => 'one-time payment',
            'billing_note_bn' => 'এককালীন পরিশোধ',
            'is_highlighted' => 1,
            'is_visible' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/pricing');
        $package->refresh();
        $this->assertEquals(18000, $package->price);
        $this->assertEquals(22000, $package->compare_price);
    }

    /*
    |--------------------------------------------------------------------------
    | Services Module
    |--------------------------------------------------------------------------
    */

    public function test_services_crud_lifecycle(): void
    {
        $editor = $this->contentEditor();

        $indexResponse = $this->actingAs($editor)->get('/admin/services');
        $indexResponse->assertOk()->assertSee('Services');

        $storeResponse = $this->actingAs($editor)->post('/admin/services', [
            'title_en' => 'Mobile App Development',
            'title_bn' => 'মোবাইল অ্যাপ ডেভেলপমেন্ট',
            'slug' => 'mobile-app-development',
            'icon' => 'phone',
            'short_description_en' => 'Native iOS & Android apps.',
            'short_description_bn' => 'নেটিভ আইওএস এবং অ্যান্ড্রয়েড অ্যাপ।',
            'sort_order' => 10,
            'is_published' => 1,
        ]);

        $storeResponse->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['slug' => 'mobile-app-development']);

        $service = Service::where('slug', 'mobile-app-development')->firstOrFail();

        $updateResponse = $this->actingAs($editor)->put("/admin/services/{$service->id}", [
            'title_en' => 'Cross-Platform App Development',
            'title_bn' => 'ক্রস-প্ল্যাটফর্ম অ্যাপ ডেভেলপমেন্ট',
            'slug' => 'cross-platform-app-development',
            'icon' => 'globe',
            'short_description_en' => 'Flutter & React Native.',
            'sort_order' => 12,
            'is_published' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['slug' => 'cross-platform-app-development']);

        $deleteResponse = $this->actingAs($editor)->delete("/admin/services/{$service->id}");
        $deleteResponse->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Portfolio Module
    |--------------------------------------------------------------------------
    */

    public function test_portfolio_crud_lifecycle(): void
    {
        $editor = $this->contentEditor();
        $category = PortfolioCategory::first() ?? PortfolioCategory::create(['name' => ['en' => 'Web App', 'bn' => 'ওয়েব অ্যাপ'], 'slug' => 'web-app']);

        $indexResponse = $this->actingAs($editor)->get('/admin/portfolio');
        $indexResponse->assertOk()->assertSee('Portfolio');

        $storeResponse = $this->actingAs($editor)->post('/admin/portfolio', [
            'title_en' => 'Pharmacy Management Portal',
            'title_bn' => 'ফার্মেসি ম্যানেজমেন্ট পোর্টাল',
            'slug' => 'pharmacy-management-portal',
            'category_id' => $category->id,
            'project_url' => 'https://pharmacy.example.com',
            'description_en' => 'Inventory and POS for medicine retail.',
            'sort_order' => 1,
            'is_published' => 1,
        ]);

        $storeResponse->assertRedirect('/admin/portfolio');
        $this->assertDatabaseHas('portfolio_items', ['slug' => 'pharmacy-management-portal']);

        $item = PortfolioItem::where('slug', 'pharmacy-management-portal')->firstOrFail();

        $updateResponse = $this->actingAs($editor)->put("/admin/portfolio/{$item->id}", [
            'title_en' => 'PharmaCloud Management Portal',
            'title_bn' => 'ফার্মাক্লাউড পোর্টাল',
            'slug' => 'pharmacloud-management-portal',
            'category_id' => $category->id,
            'project_url' => 'https://pharmacloud.example.com',
            'description_en' => 'Updated inventory management.',
            'sort_order' => 2,
            'is_published' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/portfolio');
        $this->assertDatabaseHas('portfolio_items', ['slug' => 'pharmacloud-management-portal']);

        $deleteResponse = $this->actingAs($editor)->delete("/admin/portfolio/{$item->id}");
        $deleteResponse->assertRedirect('/admin/portfolio');
        $this->assertDatabaseMissing('portfolio_items', ['id' => $item->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | FAQs Module
    |--------------------------------------------------------------------------
    */

    public function test_faqs_crud_lifecycle(): void
    {
        $editor = $this->contentEditor();

        $indexResponse = $this->actingAs($editor)->get('/admin/faqs');
        $indexResponse->assertOk()->assertSee('Frequently Asked Questions');

        $storeResponse = $this->actingAs($editor)->post('/admin/faqs', [
            'question_en' => 'Do you provide on-site training?',
            'question_bn' => 'আপনারা কি অন-সাইট ট্রেনিং প্রদান করেন?',
            'answer_en' => 'Yes, our team provides comprehensive staff training.',
            'answer_bn' => 'হ্যাঁ, আমাদের দল সম্পূর্ণ প্রশিক্ষণ প্রদান করে।',
            'group' => 'support',
            'sort_order' => 5,
            'is_active' => 1,
        ]);

        $storeResponse->assertRedirect('/admin/faqs');
        $faq = Faq::where('group', 'support')->latest('id')->firstOrFail();
        $this->assertEquals('Do you provide on-site training?', $faq->getTranslation('question', 'en'));

        $updateResponse = $this->actingAs($editor)->put("/admin/faqs/{$faq->id}", [
            'question_en' => 'Do you provide online and on-site training?',
            'question_bn' => 'আপনারা কি অনলাইন ও অন-সাইট ট্রেনিং দেন?',
            'answer_en' => 'Yes, both online and on-site training are available.',
            'answer_bn' => 'হ্যাঁ, উভয় প্রশিক্ষণ উপলব্ধ।',
            'group' => 'training',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/faqs');
        $faq->refresh();
        $this->assertEquals('training', $faq->group);

        $deleteResponse = $this->actingAs($editor)->delete("/admin/faqs/{$faq->id}");
        $deleteResponse->assertRedirect('/admin/faqs');
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Campaign Applications Module
    |--------------------------------------------------------------------------
    */

    public function test_campaign_applications_management_and_permissions(): void
    {
        $admin = $this->superAdmin();
        $sales = $this->salesUser();

        $application = CampaignApplication::create([
            'business_name' => 'Green Valley Agro',
            'name' => 'Habibur Rahman',
            'phone' => '01712999888',
            'email' => 'habib@greenvalley.com',
            'business_type' => 'Agriculture & Dairy',
            'requirements' => 'Need an e-commerce website with bKash payment gateway.',
            'review_status' => ReviewStatus::New,
            'selection_status' => SelectionStatus::Pending,
        ]);

        // Sales user can view
        $this->actingAs($sales)->get('/admin/campaign')->assertOk()->assertSee('Green Valley Agro');
        $this->actingAs($sales)->get("/admin/campaign/{$application->id}")->assertOk()->assertSee('Habibur Rahman');

        // Sales user can update status
        $updateResponse = $this->actingAs($sales)->put("/admin/campaign/{$application->id}", [
            'review_status' => ReviewStatus::Reviewing->value,
            'selection_status' => SelectionStatus::Selected->value,
            'admin_notes' => 'Verified phone number and business activity.',
        ]);
        $updateResponse->assertRedirect("/admin/campaign/{$application->id}");

        $application->refresh();
        $this->assertEquals(ReviewStatus::Reviewing, $application->review_status);
        $this->assertEquals(SelectionStatus::Selected, $application->selection_status);

        // Sales user DOES NOT have applications.delete permission -> should get 403
        $this->actingAs($sales)->delete("/admin/campaign/{$application->id}")->assertForbidden();

        // SuperAdmin can delete
        $deleteResponse = $this->actingAs($admin)->delete("/admin/campaign/{$application->id}");
        $deleteResponse->assertRedirect('/admin/campaign');
        $this->assertSoftDeleted('campaign_applications', ['id' => $application->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Contact Messages Module
    |--------------------------------------------------------------------------
    */

    public function test_contact_messages_management_and_permissions(): void
    {
        $admin = $this->superAdmin();
        $sales = $this->salesUser();

        $message = ContactMessage::create([
            'name' => 'Tanvir Ahmed',
            'email' => 'tanvir@example.com',
            'phone' => '01912345678',
            'subject' => 'Inquiry for Custom ERP',
            'message' => 'We need an integrated ERP system for our distribution company.',
            'status' => MessageStatus::New,
        ]);

        // Sales can view
        $this->actingAs($sales)->get('/admin/messages')->assertOk()->assertSee('Inquiry for Custom ERP');
        $this->actingAs($sales)->get("/admin/messages/{$message->id}")->assertOk()->assertSee('Tanvir Ahmed');

        // Sales can update
        $updateResponse = $this->actingAs($sales)->put("/admin/messages/{$message->id}", [
            'status' => MessageStatus::Replied->value,
            'notes' => 'Sent quotation via email.',
        ]);
        $updateResponse->assertRedirect("/admin/messages/{$message->id}");

        $message->refresh();
        $this->assertEquals(MessageStatus::Replied, $message->status);

        // Sales does NOT have messages.delete -> 403
        $this->actingAs($sales)->delete("/admin/messages/{$message->id}")->assertForbidden();

        // SuperAdmin can delete
        $deleteResponse = $this->actingAs($admin)->delete("/admin/messages/{$message->id}");
        $deleteResponse->assertRedirect('/admin/messages');
        $this->assertSoftDeleted('contact_messages', ['id' => $message->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Settings Module
    |--------------------------------------------------------------------------
    */

    public function test_settings_index_and_update(): void
    {
        $admin = $this->superAdmin();

        $indexResponse = $this->actingAs($admin)->get('/admin/settings');
        $indexResponse->assertOk()->assertSee('Site Settings');

        $updateResponse = $this->actingAs($admin)->put('/admin/settings', [
            'contact_phone' => '+880 1700-123456',
            'contact_email' => 'hello@juktitech.com',
            'contact_whatsapp' => '01700123456',
            'contact_address' => 'Mirpur DOHS, Dhaka, Bangladesh',
            'social_facebook' => 'https://facebook.com/juktitechbd',
            'social_linkedin' => 'https://linkedin.com/company/juktitechbd',
            'social_youtube' => 'https://youtube.com/@juktitechbd',
            'general_demo_url' => 'https://demo.juktitech.com',
        ]);

        $updateResponse->assertRedirect('/admin/settings');
        $this->assertEquals('+880 1700-123456', Setting::get('contact.phone'));
        $this->assertEquals('hello@juktitech.com', Setting::get('contact.email'));
    }
}
