<?php

namespace Tests\Feature\Admin;

use App\Enums\ApprovalStatus;
use App\Enums\InstallationStatus;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\ActivityLog;
use App\Models\CampaignApplication;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\CustomRequest;
use App\Models\Installation;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PricingPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        return User::factory()->create(['name' => 'Owner Admin'])->assignRole(User::SUPER_ADMIN);
    }

    public function test_guests_are_redirected_from_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_user_without_dashboard_permission_is_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_dashboard_renders_cleanly_when_database_has_no_orders(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Total orders')
            ->assertSee('Total customers')
            ->assertSee('Revenue')
            ->assertSee('৳0')
            ->assertSee('No orders recorded yet.')
            ->assertSee('No recent activity recorded yet.');
    }

    public function test_dashboard_displays_real_orders_and_customers(): void
    {
        $admin = $this->superAdmin();

        $customer = Customer::create([
            'name' => 'Rahim Chowdhury',
            'business_name' => 'Rahim Enterprise',
            'phone' => '01711000000',
            'email' => 'rahim@example.com',
        ]);

        $order = Order::create([
            'order_number' => 'JT-2026-0001',
            'customer_id' => $customer->id,
            'source' => OrderSource::Package,
            'status' => OrderStatus::Confirmed,
            'payment_status' => OrderPaymentStatus::Paid,
            'subtotal' => 10000,
            'total' => 10000,
        ]);

        $starterPackage = PricingPackage::where('slug', 'starter')->first();

        $order->items()->create([
            'package_id' => $starterPackage?->id,
            'description' => 'E-commerce Software · Starter',
            'quantity' => 1,
            'unit_price' => 10000,
            'line_total' => 10000,
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('JT-2026-0001')
            ->assertSee('Rahim Chowdhury')
            ->assertSee('E-commerce Software · Starter')
            ->assertSee('৳10,000')
            ->assertSee('Confirmed')
            ->assertSee('Paid');
    }

    public function test_sales_authorized_users_see_revenue_and_monthly_chart(): void
    {
        $admin = $this->superAdmin();

        $customer = Customer::create([
            'name' => 'Karim Hasan',
            'phone' => '01811000000',
        ]);

        $order = Order::create([
            'order_number' => 'JT-2026-0002',
            'customer_id' => $customer->id,
            'source' => OrderSource::Package,
            'status' => OrderStatus::Delivered,
            'payment_status' => OrderPaymentStatus::Paid,
            'subtotal' => 35000,
            'total' => 35000,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'amount' => 35000,
            'method' => PaymentMethod::Bank,
            'transaction_ref' => 'TXN998877',
            'status' => PaymentStatus::Verified,
            'paid_at' => now(),
            'verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('Revenue overview')
            ->assertSee('৳35,000')
            ->assertSee('Verified payments');
    }

    public function test_users_without_sales_permission_do_not_see_revenue_figures(): void
    {
        $editor = User::factory()->create(['name' => 'Copy Editor'])->assignRole('Content Editor');

        $response = $this->actingAs($editor)->get('/admin');

        $response->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('Revenue overview')
            ->assertDontSee('Verified payments');
    }

    public function test_operational_badges_and_counts_show_on_dashboard(): void
    {
        $admin = $this->superAdmin();

        $customer = Customer::create(['name' => 'Demo User', 'phone' => '01911000000']);
        $order = Order::create([
            'order_number' => 'JT-2026-0003',
            'customer_id' => $customer->id,
            'subtotal' => 5000,
            'total' => 5000,
        ]);

        Installation::create([
            'order_id' => $order->id,
            'domain' => 'clientstore.com',
            'status' => InstallationStatus::Pending,
        ]);

        CustomRequest::create([
            'customer_id' => $customer->id,
            'title' => 'Custom SMS Gateway',
            'requirements' => 'Integrate local SMS provider for OTP',
            'approval_status' => ApprovalStatus::Pending,
        ]);

        CampaignApplication::create([
            'reference' => 'FW-261124-ABCDE',
            'name' => 'Campaign Applicant',
            'business_name' => 'Applicant Store',
            'phone' => '01611000000',
            'business_type' => 'Retail',
            'requirements' => 'Five page site',
            'review_status' => \App\Enums\ReviewStatus::New,
            'locale' => 'en',
        ]);

        ContactMessage::create([
            'name' => 'Lead Inquirer',
            'email' => 'lead@example.com',
            'subject' => 'Enterprise inquiry',
            'message' => 'Need ERP integration details.',
            'status' => \App\Enums\MessageStatus::New,
            'locale' => 'en',
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('1 campaign application')
            ->assertSee('1 new message');
    }

    public function test_recent_activity_shows_real_log_entries(): void
    {
        $admin = $this->superAdmin();

        ActivityLog::record('login', 'Owner Admin logged in', $admin);
        ActivityLog::record('order.create', 'Order JT-2026-0001 placed');

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('Owner Admin logged in')
            ->assertSee('Order JT-2026-0001 placed');
    }
}
