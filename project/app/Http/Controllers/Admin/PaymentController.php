<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderPaymentStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::query()->with(['order.customer', 'recordedBy', 'verifiedBy']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_ref', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($oq) use ($search) {
                        $oq->where('order_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($cq) use ($search) {
                                $cq->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($method = $request->input('method')) {
            $query->where('method', $method);
        }

        $payments = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'statuses' => PaymentStatus::options(),
            'methods' => PaymentMethod::options(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.payments.create', [
            'orders' => Order::query()->with('customer')->latest('id')->take(50)->get(),
            'selectedOrderId' => $request->input('order_id'),
            'methods' => PaymentMethod::options(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'transaction_ref' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $payment = Payment::create([
            'order_id' => $validated['order_id'],
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'transaction_ref' => $validated['transaction_ref'] ?? null,
            'paid_at' => $validated['paid_at'] ? now()->parse($validated['paid_at']) : now(),
            'status' => PaymentStatus::Pending,
            'recorded_by' => auth()->id(),
            'note' => $validated['note'] ?? null,
        ]);

        ActivityLog::record('payment.record', "Recorded payment of ৳{$payment->amount} for order #{$payment->order_id}", $payment);

        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully. Awaiting verification.');
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $payment->update([
            'status' => PaymentStatus::Verified,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        // Sync order payment status
        $order = $payment->order;
        $totalVerified = $order->payments()->where('status', PaymentStatus::Verified)->sum('amount');

        if ($totalVerified >= $order->total) {
            $order->update(['payment_status' => OrderPaymentStatus::Paid]);
        } elseif ($totalVerified > 0) {
            $order->update(['payment_status' => OrderPaymentStatus::Partial]);
        }

        ActivityLog::record('payment.verify', "Verified payment #{$payment->id} (৳{$payment->amount})", $payment);

        return back()->with('success', 'Payment verified successfully.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $payment->update([
            'status' => PaymentStatus::Rejected,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        ActivityLog::record('payment.reject', "Rejected payment #{$payment->id}", $payment);

        return back()->with('success', 'Payment marked as rejected.');
    }
}
