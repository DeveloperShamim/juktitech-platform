<?php

namespace App\Http\Controllers\Site;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\SendServerPurchaseEvent;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Installation;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PricingPackage;
use App\Models\Setting;
use App\Services\ServerTracking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderCheckoutController extends Controller
{
    /** Session key holding the order numbers this visitor placed. */
    public const SESSION_ORDERS = 'checkout.orders';

    public function show(string $slug): View
    {
        $package = PricingPackage::query()
            ->where('slug', $slug)
            ->where('is_visible', true)
            ->with(['product', 'items'])
            ->firstOrFail();

        $allPackages = PricingPackage::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        return view('site.checkout', [
            'package' => $package,
            'allPackages' => $allPackages,
            'phone' => Setting::get('contact.phone') ?: config('site.contact.phone'),
            'whatsapp' => Setting::get('contact.whatsapp') ?: config('site.contact.whatsapp'),
        ]);
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $package = PricingPackage::query()
            ->where('slug', $slug)
            ->where('is_visible', true)
            ->with('product')
            ->firstOrFail();

        // Honeypot check
        if ($request->filled('company_website')) {
            return redirect()->to(lroute('home'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'business_name' => ['required', 'string', 'max:150'],
            'domain_name' => ['nullable', 'string', 'max:150'],
            'payment_option' => ['required', Rule::in(['pay_later', 'bkash', 'nagad', 'bank'])],
            'transaction_ref' => ['nullable', 'required_if:payment_option,bkash,nagad', 'string', 'max:100'],
            'sender_number' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'transaction_ref.required_if' => __('Please enter your bKash or Nagad Transaction ID (TrxID), or choose "Confirm Order First".'),
        ]);

        $order = DB::transaction(function () use ($validated, $package) {
            $phone = trim($validated['phone']);

            $email = ! empty($validated['email']) ? trim($validated['email']) : null;
            $domainName = ! empty($validated['domain_name']) ? trim($validated['domain_name']) : null;
            $notes = ! empty($validated['notes']) ? trim($validated['notes']) : null;

            $customer = Customer::query()->where('phone', $phone)->first();
            if (! $customer) {
                $customer = Customer::create([
                    'name' => trim($validated['name']),
                    'phone' => $phone,
                    'email' => $email,
                    'business_name' => trim($validated['business_name']),
                ]);
            }

            // Never let the public form change an existing customer's record: anyone who knows
            // a phone number could overwrite that client's name or email. The details typed
            // on this order are kept on the order itself so an admin can update the record.
            $submitted = array_filter([
                'Name: '.trim($validated['name']),
                $email ? 'Email: '.$email : null,
                'Business: '.trim($validated['business_name']),
            ]);

            $price = (int) $package->price;
            $scopeParts = array_filter([
                'Package: '.$package->getTranslation('name', 'en'),
                $customer->wasRecentlyCreated ? null : 'Submitted as: '.implode(', ', $submitted),
                $domainName ? 'Domain: '.$domainName : null,
                'Payment choice: '.$validated['payment_option'],
            ]);

            $order = Order::create([
                'order_number' => Order::newOrderNumber(),
                'customer_id' => $customer->id,
                'source' => OrderSource::Package,
                'status' => OrderStatus::Pending,
                'payment_status' => OrderPaymentStatus::Unpaid,
                'subtotal' => $price,
                'discount' => 0,
                'total' => $price,
                'scope_notes' => implode(' | ', $scopeParts),
                'customer_message' => $notes,
            ]);

            $order->items()->create([
                'product_id' => $package->product_id,
                'package_id' => $package->id,
                'description' => $package->getTranslation('name', 'en').' Package',
                'quantity' => 1,
                'unit_price' => $price,
                'line_total' => $price,
            ]);

            Installation::create([
                'order_id' => $order->id,
                'product_id' => $package->product_id,
            ]);

            if ($validated['payment_option'] !== 'pay_later' && ! empty($validated['transaction_ref'])) {
                $method = match ($validated['payment_option']) {
                    'bkash' => PaymentMethod::Bkash,
                    'nagad' => PaymentMethod::Nagad,
                    'bank' => PaymentMethod::Bank,
                    default => PaymentMethod::Other,
                };

                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $price,
                    'method' => $method,
                    'transaction_ref' => trim($validated['transaction_ref']),
                    'paid_at' => now(),
                    'status' => PaymentStatus::Pending,
                    'note' => ! empty($validated['sender_number'])
                        ? 'Online checkout | Sender: '.trim($validated['sender_number'])
                        : 'Submitted via online Buy Now checkout',
                ]);
            }

            return $order;
        });

        ActivityLog::record(
            'order.checkout',
            "Online Buy Now order {$order->order_number} ({$package->getTranslation('name', 'en')}) — ৳{$order->total}",
            $order
        );

        SendServerPurchaseEvent::dispatchAfterResponse($order->id, ServerTracking::context($request));

        // Only the browser that placed the order may open its confirmation page.
        $request->session()->push(self::SESSION_ORDERS, $order->order_number);

        return redirect()
            ->to(lroute('checkout.confirmed', ['orderNumber' => $order->order_number]))
            ->with('tracking_purchase_event', [
                'event_id' => ServerTracking::purchaseEventId($order),
                'transaction_id' => $order->order_number,
                'content_name' => $package->getTranslation('name', 'en').' Package',
                'content_category' => 'package',
                'content_ids' => [(string) $package->id],
                'value' => (float) $order->total,
            ]);
    }

    public function confirmed(Request $request, string $orderNumber): View
    {
        // Order numbers are sequential, so the page is limited to the session that placed the
        // order. Without this anyone could walk JT-2026-0001, 0002... and read buyers' details.
        abort_unless(in_array($orderNumber, (array) $request->session()->get(self::SESSION_ORDERS, []), true), 404);

        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->with(['customer', 'items', 'payments'])
            ->firstOrFail();

        return view('site.checkout-confirmed', [
            'order' => $order,
            'whatsapp' => Setting::get('contact.whatsapp') ?: config('site.contact.whatsapp'),
            'phone' => Setting::get('contact.phone') ?: config('site.contact.phone'),
        ]);
    }
}
