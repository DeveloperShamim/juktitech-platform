<x-layouts.admin title="Orders">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Orders</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage software package orders and customization sales.</p>
            </div>
            @can('orders.manage')
                <div>
                    <x-ui.button :href="route('admin.orders.create')" icon="plus">New Order</x-ui.button>
                </div>
            @endcan
        </div>

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-1">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search order #, customer..." class="form-input w-full">
                </div>
                <div>
                    <select name="status" class="form-input w-full">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="payment_status" class="form-input w-full">
                        <option value="">All Payment Statuses</option>
                        @foreach ($paymentStatuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('payment_status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <select name="source" class="form-input w-full">
                        <option value="">All Sources</option>
                        @foreach ($sources as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('source') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
                    @if (request()->hasAny(['search', 'status', 'payment_status', 'source']))
                        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Orders Table --}}
        <div class="card mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface border-b border-line text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Items</th>
                            <th class="px-6 py-3.5">Total</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 font-semibold text-navy-900 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-brand-600">
                                        {{ $order->order_number }}
                                    </a>
                                    <span class="block text-xs font-normal text-muted">{{ $order->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $order->customer?->name }}</div>
                                    @if ($order->customer?->business_name)
                                        <div class="text-xs text-muted">{{ $order->customer->business_name }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate text-slate-600">
                                    {{ $order->items->first()?->description ?? 'No items' }}
                                    @if ($order->items->count() > 1)
                                        <span class="text-xs text-muted">(+{{ $order->items->count() - 1 }} more)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-navy-900 whitespace-nowrap">
                                    ৳{{ number_format($order->total) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :tone="$order->status->tone()">
                                        {{ $order->status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :tone="$order->payment_status->tone()">
                                        {{ $order->payment_status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-800">
                                        <x-ui.icon name="eye" class="size-4" /> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-muted">
                                    No orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="border-t border-line p-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
