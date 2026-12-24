<x-layouts.admin title="Payments">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Payments</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Track customer transaction records, verification, and audit logs.</p>
            </div>
            @can('payments.record')
                <div>
                    <x-ui.button :href="route('admin.payments.create')" icon="plus">Record Payment</x-ui.button>
                </div>
            @endcan
        </div>

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search transaction ref, order #, customer..." class="form-input w-full">
                </div>
                <div>
                    <select name="status" class="form-input w-full">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <select name="method" class="form-input w-full">
                        <option value="">All Methods</option>
                        @foreach ($methods as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('method') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
                    @if (request()->hasAny(['search', 'status', 'method']))
                        <a href="{{ route('admin.payments.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="card mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface border-b border-line text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Method & Ref</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Recorded By</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 font-bold text-navy-900 whitespace-nowrap">
                                    ৳{{ number_format($payment->amount) }}
                                    <span class="block text-xs font-normal text-muted">{{ $payment->created_at->format('M d, Y h:i A') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $payment->order) }}" class="font-medium text-brand-600 hover:underline">
                                        {{ $payment->order?->order_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $payment->order?->customer?->name }}</div>
                                    <div class="text-xs text-muted">{{ $payment->order?->customer?->phone }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $payment->method->label() }}</div>
                                    <div class="text-xs text-muted font-mono">{{ $payment->transaction_ref ?: 'None' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :tone="$payment->status->tone()">
                                        {{ $payment->status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-xs text-muted whitespace-nowrap">
                                    {{ $payment->recordedBy?->name ?? 'System' }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @can('payments.verify')
                                        @if ($payment->status->value === 'pending')
                                            <div class="inline-flex items-center gap-2">
                                                <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                                        Verify
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="rounded-lg bg-danger-50 px-2.5 py-1 text-xs font-semibold text-danger-700 hover:bg-danger-100">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Done</span>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-muted">
                                    No payments recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                <div class="border-t border-line p-4">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
