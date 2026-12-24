<x-layouts.admin title="Order Details">
    <div class="mx-auto max-w-5xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to orders</a>
                <div class="mt-1 flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-navy-900">{{ $order->order_number }}</h1>
                    <x-ui.badge :tone="$order->status->tone()">{{ $order->status->label() }}</x-ui.badge>
                    <x-ui.badge :tone="$order->payment_status->tone()">{{ $order->payment_status->label() }}</x-ui.badge>
                </div>
            </div>
            <div class="text-sm text-slate-500">
                Created on {{ $order->created_at->format('M d, Y h:i A') }}
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Main Details --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Order Items --}}
                <div class="card overflow-hidden">
                    <div class="px-6 py-4 border-b border-line bg-surface/50 font-semibold text-navy-900">
                        Order Items
                    </div>
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase text-slate-400 border-b border-line">
                            <tr>
                                <th class="px-6 py-3">Item</th>
                                <th class="px-6 py-3 text-center">Qty</th>
                                <th class="px-6 py-3 text-right">Unit Price</th>
                                <th class="px-6 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-navy-900">{{ $item->description }}</div>
                                        @if ($item->package)
                                            <div class="text-xs text-muted">Package: {{ $item->package->name }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-right">৳{{ number_format($item->unit_price) }}</td>
                                    <td class="px-6 py-4 text-right font-semibold text-navy-900">৳{{ number_format($item->line_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t border-line bg-surface/30 font-medium">
                            <tr>
                                <td colspan="3" class="px-6 py-2.5 text-right text-slate-500">Subtotal</td>
                                <td class="px-6 py-2.5 text-right font-semibold">৳{{ number_format($order->subtotal) }}</td>
                            </tr>
                            @if ($order->discount > 0)
                                <tr>
                                    <td colspan="3" class="px-6 py-2 text-right text-slate-500">Discount</td>
                                    <td class="px-6 py-2 text-right text-danger-600">-৳{{ number_format($order->discount) }}</td>
                                </tr>
                            @endif
                            <tr class="border-t border-line text-base">
                                <td colspan="3" class="px-6 py-3.5 text-right font-bold text-navy-900">Total Amount</td>
                                <td class="px-6 py-3.5 text-right font-extrabold text-navy-900">৳{{ number_format($order->total) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Payments History --}}
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="font-semibold text-navy-900">Payments Recorded</h2>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $order->payment_status->value === 'paid' ? 'bg-success-50 text-success-700' : 'bg-warning-50 text-warning-700' }}">
                            {{ $order->payment_status->label() }}
                        </span>
                    </div>

                    <div class="mt-4 divide-y divide-line">
                        @forelse ($order->payments as $payment)
                            <div class="py-3 flex items-center justify-between text-sm">
                                <div>
                                    <div class="font-medium text-navy-900">৳{{ number_format($payment->amount) }} via {{ $payment->method->label() }}</div>
                                    <div class="text-xs text-muted">
                                        Ref: {{ $payment->transaction_ref ?: 'None' }} · {{ $payment->created_at->format('M d, Y h:i A') }}
                                    </div>
                                </div>
                                <div>
                                    <x-ui.badge :tone="$payment->status->tone()">{{ $payment->status->label() }}</x-ui.badge>
                                </div>
                            </div>
                        @empty
                            <p class="py-4 text-sm text-muted">No payments recorded for this order yet.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Where the buyer came from (saved at checkout) --}}
                @php
                    $t = (array) ($order->tracking ?? []);
                    $sourceRows = array_filter([
                        'Source' => $t['utm_source'] ?? null,
                        'Medium' => $t['utm_medium'] ?? null,
                        'Campaign' => $t['utm_campaign'] ?? null,
                        'Ad content' => $t['utm_content'] ?? null,
                        'Keyword' => $t['utm_term'] ?? null,
                        'Facebook click' => ! empty($t['fbc']) ? 'Yes' : null,
                        'Google click' => ! empty($t['gclid']) ? 'Yes' : null,
                    ]);
                @endphp
                @if ($order->tracking !== null)
                    <div class="card p-6">
                        <h3 class="text-xs font-semibold uppercase text-slate-400">Where this order came from</h3>
                        @if ($sourceRows)
                            <dl class="mt-2 grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
                                @foreach ($sourceRows as $label => $value)
                                    <dt class="text-slate-500">{{ $label }}</dt>
                                    <dd class="text-slate-800">{{ $value }}</dd>
                                @endforeach
                            </dl>
                        @else
                            <p class="mt-1 text-sm text-slate-700">Direct visit (no ad or campaign link)</p>
                        @endif
                        <p class="mt-3 text-xs text-slate-500">
                            Sale reported to ad platforms:
                            {{ $order->purchase_tracked_at ? $order->purchase_tracked_at->format('d M Y, H:i') : 'not yet, it is sent when the payment is verified' }}
                        </p>
                    </div>
                @endif

                {{-- Scope Notes --}}
                @if ($order->scope_notes || $order->admin_notes)
                    <div class="card p-6 space-y-4">
                        @if ($order->scope_notes)
                            <div>
                                <h3 class="text-xs font-semibold uppercase text-slate-400">Agreed Scope</h3>
                                <p class="mt-1 text-sm text-slate-700 whitespace-pre-line">{{ $order->scope_notes }}</p>
                            </div>
                        @endif
                        @if ($order->admin_notes)
                            <div class="border-t border-line pt-4">
                                <h3 class="text-xs font-semibold uppercase text-slate-400">Internal Admin Notes</h3>
                                <p class="mt-1 text-sm text-slate-700 whitespace-pre-line">{{ $order->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Customer Info --}}
                <div class="card p-6">
                    <h2 class="font-semibold text-navy-900">Customer</h2>
                    <div class="mt-3 text-sm">
                        <div class="font-bold text-navy-900">
                            <a href="{{ route('admin.customers.show', $order->customer) }}" class="hover:text-brand-600">
                                {{ $order->customer->name }}
                            </a>
                        </div>
                        @if ($order->customer->business_name)
                            <div class="text-xs text-muted">{{ $order->customer->business_name }}</div>
                        @endif
                        <div class="mt-3 space-y-1 text-slate-600">
                            <div>Phone: <a href="tel:{{ $order->customer->phone }}" class="text-brand-600">{{ $order->customer->phone }}</a></div>
                            @if ($order->customer->email)
                                <div>Email: <a href="mailto:{{ $order->customer->email }}" class="text-brand-600">{{ $order->customer->email }}</a></div>
                            @endif
                            @if ($order->customer->address)
                                <div class="text-xs text-muted mt-1">{{ $order->customer->address }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Status Management Form --}}
                @can('orders.manage')
                    <div class="card p-6">
                        <h2 class="font-semibold text-navy-900">Update Status</h2>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="status" class="block text-xs font-medium text-slate-500">Order Status</label>
                                <select id="status" name="status" class="form-input mt-1 w-full text-sm">
                                    @foreach ($statuses as $val => $lbl)
                                        <option value="{{ $val }}" @selected($order->status->value === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="payment_status" class="block text-xs font-medium text-slate-500">Payment Status</label>
                                <select id="payment_status" name="payment_status" class="form-input mt-1 w-full text-sm">
                                    @foreach ($paymentStatuses as $val => $lbl)
                                        <option value="{{ $val }}" @selected($order->payment_status->value === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="admin_notes" class="block text-xs font-medium text-slate-500">Add Notes</label>
                                <textarea id="admin_notes" name="admin_notes" rows="3" class="form-input mt-1 w-full text-sm" placeholder="Update notes...">{{ $order->admin_notes }}</textarea>
                            </div>

                            <x-ui.button type="submit" size="sm" class="w-full">Save Changes</x-ui.button>
                        </form>
                    </div>
                @endcan

                {{-- Delete Order --}}
                @can('orders.delete')
                    <div class="card p-6 border-danger-200">
                        <h2 class="font-semibold text-danger-700">Delete Order</h2>
                        <p class="mt-1 text-xs text-muted">Remove this order record from the system.</p>
                        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="mt-4" onsubmit="return confirm('Are you sure you want to delete this order?');">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="secondary" size="sm" class="w-full !text-danger-600 hover:!bg-danger-50">
                                Delete Order
                            </x-ui.button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</x-layouts.admin>
