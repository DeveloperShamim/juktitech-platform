<?php

namespace Tests\Feature\Admin;

use App\Enums\ApprovalStatus;
use App\Enums\DevStatus;
use App\Enums\InstallationStatus;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\CustomRequest;
use App\Models\Installation;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PricingPackage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesAndDeliveryTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        return User::factory()->create(['name' => 'Owner Admin'])->assignRole(User::SUPER_ADMIN);
    }

    private function salesUser(): User
    {
        return User::factory()->create(['name' => 'Sales Person'])->assignRole('Sales');
    }

    private function contentEditor(): User
    {
        return User::factory()->create(['name' => 'Content Editor'])->assignRole('Content Editor');
    }

    /*
    |--------------------------------------------------------------------------
    | Orders Module
    |--------------------------------------------------------------------------
    */

    public function test_orders_index_and_details(): void
    {
        $sales = $this->salesUser();

        $customer = Customer::create([
            'name' => 'Shakil Ahmed',
            'phone' => '01700112233',
            'business_name' => 'Shakil Fashion',
        ]);

        $order = Order::create([
            'order_number' => 'JT-2026-9001',
            'customer_id' => $customer->id,
            'source' => OrderSource::Package,
            'status' => OrderStatus::Pending,
            'payment_status' => OrderPaymentStatus::Unpaid,
            'subtotal' => 15000,
            'total' => 15000,
        ]);

        $response = $this->actingAs($sales)->get('/admin/orders');
        $response->assertOk()
            ->assertSee('JT-2026-9001')
            ->assertSee('Shakil Ahmed');

        $showResponse = $this->actingAs($sales)->get("/admin/orders/{$order->id}");
        $showResponse->assertOk()
            ->assertSee('JT-2026-9001')
            ->assertSee('Shakil Fashion');

        $editor = $this->contentEditor();
        $this->actingAs($editor)->get('/admin/orders')->assertForbidden();
    }

    public function test_order_creation_and_auto_installation(): void
    {
        $sales = $this->salesUser();

        $customer = Customer::create([
            'name' => 'Mahmudul Hasan',
            'phone' => '01899001122',
        ]);

        $package = PricingPackage::first();

        $response = $this->actingAs($sales)->post('/admin/orders', [
            'customer_id' => $customer->id,
            'source' => OrderSource::Package->value,
            'package_id' => $package?->id,
            'description' => 'E-commerce Software · Starter',
            'unit_price' => 10000,
            'quantity' => 1,
            'discount' => 1000,
            'scope_notes' => 'Setup standard store with bKash gateway.',
        ]);

        $order = Order::where('customer_id', $customer->id)->latest('id')->firstOrFail();
        $response->assertRedirect("/admin/orders/{$order->id}");

        $this->assertEquals(9000, $order->total);
        $this->assertEquals(1000, $order->discount);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'unit_price' => 10000,
        ]);

        // Auto installation created
        $this->assertDatabaseHas('installations', [
            'order_id' => $order->id,
            'status' => InstallationStatus::Pending->value,
        ]);
    }

    public function test_order_status_update_and_delete_permissions(): void
    {
        $admin = $this->superAdmin();
        $sales = $this->salesUser();

        $customer = Customer::create([
            'name' => 'Rafiqul Islam',
            'phone' => '01555667788',
        ]);

        $order = Order::create([
            'order_number' => 'JT-2026-9002',
            'customer_id' => $customer->id,
            'source' => OrderSource::Package,
            'status' => OrderStatus::Pending,
            'payment_status' => OrderPaymentStatus::Unpaid,
            'subtotal' => 20000,
            'total' => 20000,
        ]);

        // Update status to Confirmed
        $updateResponse = $this->actingAs($sales)->put("/admin/orders/{$order->id}", [
            'status' => OrderStatus::Confirmed->value,
            'payment_status' => OrderPaymentStatus::Partial->value,
            'admin_notes' => 'Deposit confirmed over phone.',
        ]);

        $updateResponse->assertRedirect("/admin/orders/{$order->id}");
        $order->refresh();
        $this->assertEquals(OrderStatus::Confirmed, $order->status);
        $this->assertNotNull($order->confirmed_at);

        // Sales user cannot delete orders -> 403
        $this->actingAs($sales)->delete("/admin/orders/{$order->id}")->assertForbidden();

        // SuperAdmin can delete
        $deleteResponse = $this->actingAs($admin)->delete("/admin/orders/{$order->id}");
        $deleteResponse->assertRedirect('/admin/orders');
        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Customers Module
    |--------------------------------------------------------------------------
    */

    public function test_customers_crud_lifecycle(): void
    {
        $sales = $this->salesUser();

        $createResponse = $this->actingAs($sales)->get('/admin/customers/create');
        $createResponse->assertOk()->assertSee('Add Customer');

        $storeResponse = $this->actingAs($sales)->post('/admin/customers', [
            'name' => 'Nazmul Huda',
            'business_name' => 'Huda Traders',
            'phone' => '01711223344',
            'email' => 'huda@traders.com',
            'address' => 'Chittagong, Bangladesh',
            'notes' => 'Import-export retailer.',
        ]);

        $customer = Customer::where('email', 'huda@traders.com')->firstOrFail();
        $storeResponse->assertRedirect("/admin/customers/{$customer->id}");

        $showResponse = $this->actingAs($sales)->get("/admin/customers/{$customer->id}");
        $showResponse->assertOk()->assertSee('Huda Traders');

        $updateResponse = $this->actingAs($sales)->put("/admin/customers/{$customer->id}", [
            'name' => 'Nazmul Huda Chowdhury',
            'business_name' => 'Huda Group',
            'phone' => '01711223344',
            'email' => 'huda@hudagroup.com',
            'address' => 'Agrabad C/A, Chittagong',
        ]);

        $updateResponse->assertRedirect("/admin/customers/{$customer->id}");
        $customer->refresh();
        $this->assertEquals('Huda Group', $customer->business_name);
        $this->assertEquals('huda@hudagroup.com', $customer->email);
    }

    /*
    |--------------------------------------------------------------------------
    | Payments Module
    |--------------------------------------------------------------------------
    */

    public function test_payments_recording_and_verification(): void
    {
        $admin = $this->superAdmin();
        $sales = $this->salesUser();

        $customer = Customer::create([
            'name' => 'Mominul Haque',
            'phone' => '01999887766',
        ]);

        $order = Order::create([
            'order_number' => 'JT-2026-9003',
            'customer_id' => $customer->id,
            'source' => OrderSource::Package,
            'status' => OrderStatus::Confirmed,
            'payment_status' => OrderPaymentStatus::Unpaid,
            'subtotal' => 10000,
            'total' => 10000,
        ]);

        // Sales records payment
        $recordResponse = $this->actingAs($sales)->post('/admin/payments', [
            'order_id' => $order->id,
            'amount' => 10000,
            'method' => PaymentMethod::Bkash->value,
            'transaction_ref' => '9H7F5D3S',
            'paid_at' => now()->format('Y-m-d H:i:s'),
            'note' => 'Paid from customer personal wallet.',
        ]);

        $recordResponse->assertRedirect('/admin/payments');
        $payment = Payment::where('transaction_ref', '9H7F5D3S')->firstOrFail();
        $this->assertEquals(PaymentStatus::Pending, $payment->status);

        // Sales user does NOT have payments.verify permission -> 403
        $this->actingAs($sales)->put("/admin/payments/{$payment->id}/verify")->assertForbidden();

        // SuperAdmin verifies payment
        $verifyResponse = $this->actingAs($admin)->put("/admin/payments/{$payment->id}/verify");
        $verifyResponse->assertRedirect();

        $payment->refresh();
        $order->refresh();

        $this->assertEquals(PaymentStatus::Verified, $payment->status);
        $this->assertEquals($admin->id, $payment->verified_by);
        // Order payment status auto transitioned to Paid
        $this->assertEquals(OrderPaymentStatus::Paid, $order->payment_status);
    }

    /*
    |--------------------------------------------------------------------------
    | Installations Module
    |--------------------------------------------------------------------------
    */

    public function test_installations_management(): void
    {
        $admin = $this->superAdmin();

        $customer = Customer::create([
            'name' => 'Tariqul Islam',
            'phone' => '01666778899',
        ]);

        $order = Order::create([
            'order_number' => 'JT-2026-9004',
            'customer_id' => $customer->id,
            'source' => OrderSource::Package,
            'status' => OrderStatus::Confirmed,
            'payment_status' => OrderPaymentStatus::Paid,
            'subtotal' => 10000,
            'total' => 10000,
        ]);

        $installation = Installation::create([
            'order_id' => $order->id,
            'status' => InstallationStatus::Pending,
        ]);

        $showResponse = $this->actingAs($admin)->get("/admin/installations/{$installation->id}");
        $showResponse->assertOk()->assertSee('Installation for Order #JT-2026-9004');

        $updateResponse = $this->actingAs($admin)->put("/admin/installations/{$installation->id}", [
            'status' => InstallationStatus::Completed->value,
            'domain' => 'clientstore.com',
            'hosting_provider' => 'DigitalOcean Ubuntu 24.04',
            'access_notes' => 'IP: 192.241.150.20, Port: 22',
            'delivery_notes' => 'Delivered credentials via WhatsApp.',
        ]);

        $updateResponse->assertRedirect();
        $installation->refresh();

        $this->assertEquals(InstallationStatus::Completed, $installation->status);
        $this->assertEquals('clientstore.com', $installation->domain);
        $this->assertEquals('IP: 192.241.150.20, Port: 22', $installation->access_notes);
        $this->assertNotNull($installation->completed_at);
    }

    /*
    |--------------------------------------------------------------------------
    | Custom Requests Module
    |--------------------------------------------------------------------------
    */

    public function test_custom_requests_management(): void
    {
        $admin = $this->superAdmin();

        $customer = Customer::create([
            'name' => 'Asif Mehmood',
            'phone' => '01444556677',
        ]);

        $createResponse = $this->actingAs($admin)->get('/admin/customizations/create');
        $createResponse->assertOk()->assertSee('New Custom Request');

        $storeResponse = $this->actingAs($admin)->post('/admin/customizations', [
            'customer_id' => $customer->id,
            'title' => 'Custom SMS Gateway Integration',
            'requirements' => 'Need integrated Greenweb SMS gateway for order confirmation alerts.',
            'quoted_amount' => 6000,
            'due_date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        $custom = CustomRequest::where('title', 'Custom SMS Gateway Integration')->firstOrFail();
        $storeResponse->assertRedirect("/admin/customizations/{$custom->id}");

        $updateResponse = $this->actingAs($admin)->put("/admin/customizations/{$custom->id}", [
            'title' => 'Custom SMS Gateway Integration Pro',
            'requirements' => 'SMS gateway + delivery tracking SMS.',
            'approval_status' => ApprovalStatus::Approved->value,
            'dev_status' => DevStatus::Done->value,
            'quoted_amount' => 7500,
        ]);

        $updateResponse->assertRedirect();
        $custom->refresh();

        $this->assertEquals(ApprovalStatus::Approved, $custom->approval_status);
        $this->assertEquals(DevStatus::Done, $custom->dev_status);
        $this->assertEquals(7500, $custom->quoted_amount);
    }
}
