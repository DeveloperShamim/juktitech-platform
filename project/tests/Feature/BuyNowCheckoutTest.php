<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PricingPackage;
use App\Models\Setting;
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

        Http::assertSent(function ($request) use ($order) {
            return str_contains($request->url(), 'graph.facebook.com/v21.0/123456789012345/events')
                && ($request->data()['data'][0]['event_name'] ?? null) === 'Purchase'
                && ($request->data()['data'][0]['event_id'] ?? null) === 'purchase-'.$order->order_number;
        });
    }

    public function test_buy_now_pay_later_creates_order_without_payment_record(): void
    {
        $pkg = $this->seedPackage();

        $this->post('/bn/order/'.$pkg->slug, [
            'name' => 'Tanvir Hasan',
            'phone' => '01811223344',
            'business_name' => 'Tanvir Mart',
            'payment_option' => 'pay_later',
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
}
