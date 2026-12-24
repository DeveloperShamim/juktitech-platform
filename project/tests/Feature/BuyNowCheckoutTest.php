<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PricingPackage;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BuyNowCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function seedPackage(): PricingPackage
    {
        return PricingPackage::updateOrCreate(
            ['slug' => 'starter'],
            [
                'name' => ['en' => 'Starter', 'bn' => 'স্টার্টার'],
                'summary' => ['en' => 'Ready online store', 'bn' => 'রেডি অনলাইন স্টোর'],
                'price' => 5000,
                'is_highlighted' => true,
                'is_visible' => true,
                'sort_order' => 1,
            ]
        );
    }

    public function test_checkout_page_renders_in_bangla_and_english(): void
    {
        $pkg = $this->seedPackage();

        $this->get('/order/'.$pkg->slug)
            ->assertOk()
            ->assertSee('Starter')
            ->assertSee('5,000')
            ->assertSee('Complete Your Order');

        $this->get('/bn/order/'.$pkg->slug)
            ->assertOk()
            ->assertSee('স্টার্টার')
            ->assertSee('অর্ডার সম্পন্ন করুন');
    }

    public function test_buy_now_with_bkash_creates_order_payment_installation_and_fires_server_capi(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);

        Setting::updateOrCreate(['key' => 'tracking.meta_pixel_id'], ['group' => 'tracking', 'value' => '123456789012345']);
        Setting::updateOrCreate(['key' => 'tracking.meta_capi_token'], ['group' => 'tracking', 'value' => 'EAAtesttoken123']);
        Cache::forget(Setting::CACHE_KEY);

        $pkg = $this->seedPackage();

        $response = $this->post('/order/'.$pkg->slug, [
            'name' => 'Rafi Ahmed',
            'phone' => '01711223344',
            'email' => 'rafi@example.com',
            'business_name' => 'Vantor BD',
            'domain_name' => 'vantorbd.com',
            'payment_option' => 'bkash',
            'product' => 'ecommerce-software',
            'sender_number' => '01711223344',
            'transaction_ref' => 'BKA99887766',
            'notes' => 'Need fast delivery',
        ]);

        $order = Order::query()->with(['customer', 'items', 'payments', 'installation'])->first();
        $this->assertNotNull($order);
        $this->assertSame(5000, $order->total);
        $this->assertSame('Rafi Ahmed', $order->customer->name);
        $this->assertCount(1, $order->items);
        $this->assertNotNull($order->installation);
        $this->assertCount(1, $order->payments);
        $this->assertSame(PaymentMethod::Bkash, $order->payments->first()->method);
        $this->assertSame(PaymentStatus::Pending, $order->payments->first()->status);
        $this->assertSame('BKA99887766', $order->payments->first()->transaction_ref);

        $response->assertRedirect(url('/order/confirmed/'.$order->order_number));

        $this->get('/order/confirmed/'.$order->order_number)
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Rafi Ahmed');

        // Placing the order is a lead. The sale is only reported once the payment is verified.
        Http::assertSent(function ($request) use ($order) {
            return str_contains($request->url(), 'graph.facebook.com/v21.0/123456789012345/events')
                && ($request->data()['data'][0]['event_name'] ?? null) === 'Lead'
                && ($request->data()['data'][0]['event_id'] ?? null) === 'lead-order-'.$order->order_number;
        });
        Http::assertNotSent(fn ($request) => ($request->data()['data'][0]['event_name'] ?? null) === 'Purchase');
        $this->assertNull($order->purchase_tracked_at);
    }

    public function test_buy_now_pay_later_creates_order_without_payment_record(): void
    {
        $pkg = $this->seedPackage();

        $this->post('/bn/order/'.$pkg->slug, [
            'name' => 'Tanvir Hasan',
            'phone' => '01811223344',
            'business_name' => 'Tanvir Mart',
            'payment_option' => 'pay_later',
            'product' => 'ecommerce-software',
        ])->assertRedirect();

        $order = Order::query()->with('payments')->first();
        $this->assertNotNull($order);
        $this->assertCount(0, $order->payments);
    }

    public function test_order_confirmation_page_is_only_shown_to_the_buyer(): void
    {
        $pkg = $this->seedPackage();

        $this->post('/order/'.$pkg->slug, [
            'name' => 'Rafi Ahmed',
            'phone' => '01711223344',
            'business_name' => 'Vantor BD',
            'payment_option' => 'pay_later',
            'product' => 'ecommerce-software',
        ])->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->get('/order/confirmed/'.$order->order_number)->assertOk()->assertSee('Rafi Ahmed');

        // A different visitor guessing the sequential order number sees nothing.
        $this->flushSession();
        $this->get('/order/confirmed/'.$order->order_number)->assertNotFound();
    }

    public function test_checkout_does_not_overwrite_an_existing_customer(): void
    {
        $pkg = $this->seedPackage();
        $customer = Customer::create([
            'name' => 'Real Owner',
            'phone' => '01711223344',
            'email' => 'owner@example.com',
            'business_name' => 'Owner Shop',
        ]);

        $this->post('/order/'.$pkg->slug, [
            'name' => 'Someone Else',
            'phone' => '01711223344',
            'email' => 'attacker@example.com',
            'business_name' => 'Fake Shop',
            'payment_option' => 'pay_later',
            'product' => 'ecommerce-software',
        ])->assertRedirect();

        $customer->refresh();
        $this->assertSame('Real Owner', $customer->name);
        $this->assertSame('owner@example.com', $customer->email);
        $this->assertSame('Owner Shop', $customer->business_name);

        $order = Order::query()->firstOrFail();
        $this->assertSame($customer->id, $order->customer_id);
        $this->assertStringContainsString('Someone Else', $order->scope_notes);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /** Two ready-made stores share the same packages, like Vantor and Ghorer Bazar on the live site. */
    private function seedStores(PricingPackage $package): array
    {
        $vantor = Product::updateOrCreate(['slug' => 'ecommerce-software'], ['name' => ['en' => 'Vantor Gadget Store', 'bn' => 'ভ্যান্টর গ্যাজেট স্টোর'], 'starting_price' => 5000, 'status' => 'published', 'sort_order' => 1]);
        $grocery = Product::updateOrCreate(['slug' => 'grocery-organic-ecommerce'], ['name' => ['en' => 'Ghorer Bazar Grocery Store', 'bn' => 'ঘরের বাজার গ্রোসারি স্টোর'], 'starting_price' => 5000, 'status' => 'published', 'sort_order' => 2]);
        $package->update(['product_id' => $vantor->id]);

        return [$vantor, $grocery];
    }

    public function test_checkout_asks_which_store_and_preselects_the_one_from_the_product_page(): void
    {
        $pkg = $this->seedPackage();
        [, $grocery] = $this->seedStores($pkg);

        $this->get('/order/'.$pkg->slug)
            ->assertOk()
            ->assertSee('Choose your store')
            ->assertSee('Vantor Gadget Store')
            ->assertSee('Ghorer Bazar Grocery Store')
            ->assertDontSee('value="grocery-organic-ecommerce" class="peer sr-only" required checked', false);

        $this->get('/order/'.$pkg->slug.'?product='.$grocery->slug)
            ->assertOk()
            ->assertSee('value="grocery-organic-ecommerce" class="peer sr-only" required checked', false);

        $this->get('/bn/order/'.$pkg->slug)->assertOk()->assertSee('কোন স্টোরটি চান?');
    }

    public function test_order_records_the_chosen_store(): void
    {
        $pkg = $this->seedPackage();
        [, $grocery] = $this->seedStores($pkg);

        $this->post('/order/'.$pkg->slug, [
            'name' => 'Tanvir Hasan',
            'phone' => '01811223344',
            'business_name' => 'Tanvir Mart',
            'payment_option' => 'pay_later',
            'product' => $grocery->slug,
        ])->assertRedirect();

        $order = Order::query()->with(['items', 'installation'])->first();
        $this->assertSame($grocery->id, $order->items->first()->product_id);
        $this->assertSame($grocery->id, $order->installation->product_id);
        $this->assertStringContainsString('Store: Ghorer Bazar Grocery Store', $order->scope_notes);
    }

    public function test_order_needs_a_store_when_there_is_more_than_one(): void
    {
        $pkg = $this->seedPackage();
        $this->seedStores($pkg);

        $this->post('/order/'.$pkg->slug, [
            'name' => 'Tanvir Hasan',
            'phone' => '01811223344',
            'business_name' => 'Tanvir Mart',
            'payment_option' => 'pay_later',
        ])->assertSessionHasErrors('product');

        $this->assertSame(0, Order::query()->count());
    }

    public function test_purchase_is_reported_once_when_the_payment_is_verified(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);
        Setting::updateOrCreate(['key' => 'tracking.meta_pixel_id'], ['group' => 'tracking', 'value' => '123456789012345']);
        Setting::updateOrCreate(['key' => 'tracking.meta_capi_token'], ['group' => 'tracking', 'value' => 'EAAB-test-token']);
        Cache::forget(Setting::CACHE_KEY);
        $this->seed(RolesAndPermissionsSeeder::class);
        $pkg = $this->seedPackage();

        $this->withCookie('_fbp', 'fb.1.1700000000000.123456789')
            ->get('/?utm_source=facebook&utm_campaign=winter&fbclid=AbCdEfGhIjKlMnOp');
        $this->withCookie('_fbp', 'fb.1.1700000000000.123456789')->post('/order/'.$pkg->slug, [
            'name' => 'Rafi Ahmed',
            'phone' => '01711223344',
            'business_name' => 'Vantor BD',
            'payment_option' => 'bkash',
            'transaction_ref' => 'BKA11',
        ])->assertRedirect();

        $order = Order::query()->with('payments')->firstOrFail();
        $this->assertSame('facebook', $order->tracking['utm_source']);
        $this->assertStringEndsWith('.AbCdEfGhIjKlMnOp', $order->tracking['fbc']);
        Http::assertNotSent(fn ($request) => ($request->data()['data'][0]['event_name'] ?? null) === 'Purchase');

        $admin = User::factory()->create()->assignRole(User::SUPER_ADMIN);
        $this->actingAs($admin)->put('/admin/payments/'.$order->payments->first()->id.'/verify')->assertRedirect();
        // Verifying again (or editing the order later) must not report the sale twice.
        $this->actingAs($admin)->put('/admin/payments/'.$order->payments->first()->id.'/verify')->assertRedirect();

        $purchases = Http::recorded(fn ($request) => ($request->data()['data'][0]['event_name'] ?? null) === 'Purchase');
        $this->assertCount(1, $purchases);
        $event = $purchases[0][0]->data()['data'][0];
        $this->assertSame('purchase-'.$order->order_number, $event['event_id']);
        $this->assertSame(5000.0, $event['custom_data']['value']);
        $this->assertSame('fb.1.1700000000000.123456789', $event['user_data']['fbp']);
        $this->assertNotNull($order->fresh()->purchase_tracked_at);
    }

    public function test_new_order_sends_an_admin_alert_email(): void
    {
        config(['services.alerts.email' => 'owner@example.com']);
        $pkg = $this->seedPackage();

        $this->post('/order/'.$pkg->slug, [
            'name' => 'Rafi Ahmed',
            'phone' => '01711223344',
            'business_name' => 'Vantor BD',
            'payment_option' => 'pay_later',
            'product' => collect(\App\Support\SiteContent::products())->first(fn ($p) => ! empty($p['starting_price']) && empty($p['sample']))['slug'] ?? null,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertNotNull(Order::query()->first());
        $sent = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $sent);
        $this->assertStringContainsString('New order', $sent->first()->getOriginalMessage()->getSubject());
        $this->assertSame('owner@example.com', $sent->first()->getOriginalMessage()->getTo()[0]->getAddress());
    }
}
