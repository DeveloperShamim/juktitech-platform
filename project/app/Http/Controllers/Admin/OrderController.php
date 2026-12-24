<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Installation;
use App\Models\Order;
use App\Models\PricingPackage;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->with(['customer', 'items']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('business_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($source = $request->input('source')) {
            $query->where('source', $source);
        }

        $orders = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => OrderStatus::options(),
            'paymentStatuses' => OrderPaymentStatus::options(),
            'sources' => OrderSource::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.orders.create', [
            'customers' => Customer::query()->orderBy('name')->get(),
            'packages' => PricingPackage::query()->where('is_visible', true)->orderBy('sort_order')->get(),
            'products' => Product::query()->published()->orderBy('sort_order')->get(),
            'sources' => OrderSource::options(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'source' => ['required', Rule::enum(OrderSource::class)],
            'description' => ['required', 'string', 'max:255'],
            'package_id' => ['nullable', 'exists:pricing_packages,id'],
            'product_id' => ['nullable', 'exists:products,id'],
            'unit_price' => ['required', 'integer', 'min:0'],
            'quantity' => ['required', 'integer', 'min:1'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'scope_notes' => ['nullable', 'string', 'max:2000'],
            'customer_message' => ['nullable', 'string', 'max:2000'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $subtotal = $validated['unit_price'] * $validated['quantity'];
        $discount = $validated['discount'] ?? 0;
        $total = max(0, $subtotal - $discount);

        $order = DB::transaction(function () use ($validated, $subtotal, $discount, $total) {
            $order = Order::create([
                'order_number' => Order::newOrderNumber(),
                'customer_id' => $validated['customer_id'],
                'source' => $validated['source'],
                'status' => OrderStatus::Pending,
                'payment_status' => OrderPaymentStatus::Unpaid,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'scope_notes' => $validated['scope_notes'] ?? null,
                'customer_message' => $validated['customer_message'] ?? null,
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            $order->items()->create([
                'product_id' => $validated['product_id'] ?? null,
                'package_id' => $validated['package_id'] ?? null,
                'description' => $validated['description'],
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['unit_price'],
                'line_total' => $subtotal,
            ]);

            // Auto create installation record for products/packages
            Installation::create([
                'order_id' => $order->id,
                'product_id' => $validated['product_id'] ?? null,
            ]);

            return $order;
        });

        ActivityLog::record('order.create', "Created order {$order->order_number} for total ৳{$order->total}", $order);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $order->load([
            'customer',
            'items.product',
            'items.package',
            'payments.recordedBy',
            'payments.verifiedBy',
            'installation.assignee',
            'customRequests.assignee',
        ]);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => OrderStatus::options(),
            'paymentStatuses' => OrderPaymentStatus::options(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'payment_status' => ['required', Rule::enum(OrderPaymentStatus::class)],
            'scope_notes' => ['nullable', 'string', 'max:2000'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $updates = $validated;

        if ($validated['status'] === OrderStatus::Confirmed->value && ! $order->confirmed_at) {
            $updates['confirmed_at'] = now();
        }

        if ($validated['status'] === OrderStatus::Delivered->value && ! $order->delivered_at) {
            $updates['delivered_at'] = now();
        }

        $order->update($updates);

        ActivityLog::record('order.update', "Updated order {$order->order_number} status to {$order->status->label()}", $order);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $number = $order->order_number;
        $order->delete();

        ActivityLog::record('order.delete', "Deleted order {$number}");

        return redirect()->route('admin.orders.index')->with('success', "Order {$number} deleted successfully.");
    }
}
