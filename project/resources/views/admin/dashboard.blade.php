<x-layouts.admin title="Dashboard">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Dashboard</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Overview of orders, payments and work in progress.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @if ($stats['unread_messages'] > 0)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-brand-700 ring-1 ring-brand-100">
                        <span class="size-2 rounded-full bg-brand-600"></span>
                        {{ $stats['unread_messages'] }} new message{{ $stats['unread_messages'] > 1 ? 's' : '' }}
                    </span>
                @endif
                @if ($stats['pending_applications'] > 0)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-warning-700 ring-1 ring-amber-200">
                        <span class="size-2 rounded-full bg-warning-500"></span>
                        {{ $stats['pending_applications'] }} campaign application{{ $stats['pending_applications'] > 1 ? 's' : '' }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Stats grid --}}
        <div class="mt-6 grid gap-4 sm:grid-cols-2 {{ $canSeeSales ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }}">
            <x-admin.stat-card label="Total orders" :value="number_format($stats['total_orders'])" icon="cart" hint="All time" />
            <x-admin.stat-card label="Total customers" :value="number_format($stats['total_customers'])" icon="users" tone="navy" hint="All time" />
            @if ($canSeeSales)
                <x-admin.stat-card label="Revenue" :value="'৳' . number_format($stats['revenue'])" icon="chart" tone="success" hint="Verified payments" />
            @endif
            <x-admin.stat-card label="Pending installations" :value="number_format($stats['pending_installations'])" icon="server" tone="warning" hint="Needs action" />
            <x-admin.stat-card label="Customization requests" :value="number_format($stats['customization_requests'])" icon="wrench" tone="warning" hint="Awaiting quote" />
        </div>

        <div class="mt-6 grid gap-6 {{ $canSeeSales ? 'xl:grid-cols-3' : 'xl:grid-cols-2' }}">
            {{-- Revenue overview (sales authorized only) --}}
            @if ($canSeeSales)
                <x-admin.panel title="Revenue overview" class="xl:col-span-2">
                    <x-slot:action><span class="text-sm text-muted">Last 6 months</span></x-slot:action>
                    <div class="p-6 pt-3">
                        <div class="flex h-72 items-end gap-3 border-b border-line sm:gap-6" role="img" aria-label="Bar chart of monthly revenue">
                            @foreach ($chartBars as $bar)
                                <div class="group relative flex h-full flex-1 items-end justify-center">
                                    <span class="pointer-events-none absolute -top-8 hidden rounded bg-navy-900 px-2 py-1 text-[11px] font-medium text-white shadow group-hover:block whitespace-nowrap z-10">
                                        ৳{{ number_format($bar['amount']) }}
                                    </span>
                                    <span class="w-full rounded-t-md transition-all duration-300 {{ $loop->last ? 'bg-brand-600' : 'bg-slate-200 group-hover:bg-brand-400' }}" style="height: {{ $bar['height'] }}%"></span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-2 flex gap-3 text-center text-xs text-muted sm:gap-6">
                            @foreach ($chartBars as $bar)
                                <span class="flex-1">{{ $bar['month'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </x-admin.panel>
            @endif

            {{-- Recent activity --}}
            <x-admin.panel title="Recent activity" class="{{ $canSeeSales ? '' : 'xl:col-span-2' }}">
                @if ($activity->isEmpty())
                    <div class="p-8 text-center text-sm text-muted">
                        <x-ui.icon name="bell" class="mx-auto mb-2 size-8 text-slate-300" />
                        No recent activity recorded yet.
                    </div>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($activity as $item)
                            <li class="flex gap-3 px-6 py-3.5">
                                <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-surface text-navy-900">
                                    <x-ui.icon :name="$item->icon()" class="size-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm text-ink truncate">{{ $item->description }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ $item->created_at?->diffForHumans() }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.panel>
        </div>

        {{-- Recent orders table --}}
        <x-admin.panel title="Recent orders" class="mt-6">
            <x-slot:action>
                <x-ui.badge>Showing {{ $recentOrders->count() }} of {{ $stats['total_orders'] }}</x-ui.badge>
            </x-slot:action>
            @if ($recentOrders->isEmpty())
                <div class="p-12 text-center text-sm text-muted">
                    <x-ui.icon name="cart" class="mx-auto mb-2 size-8 text-slate-300" />
                    No orders recorded yet.
                </div>
            @else
                <div class="relative overflow-x-auto">
                    <table class="w-full min-w-[44rem] text-left text-sm">
                        <thead class="text-xs font-medium text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3">Order</th>
                                <th scope="col" class="px-6 py-3">Customer</th>
                                <th scope="col" class="px-6 py-3">Product / package</th>
                                <th scope="col" class="px-6 py-3 text-right">Total</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                                <th scope="col" class="px-6 py-3">Payment</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($recentOrders as $order)
                                <tr class="hover:bg-surface/60">
                                    <td class="px-6 py-3.5 font-medium whitespace-nowrap text-navy-900">{{ $order->order_number }}</td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-ink">{{ $order->customer?->name ?? '—' }}</td>
                                    <td class="px-6 py-3.5 text-muted">
                                        @if ($order->items->isNotEmpty())
                                            {{ $order->items->map(fn ($i) => $i->description ?: $i->package?->name ?? $i->product?->name)->filter()->join(', ') }}
                                        @else
                                            Custom inquiry
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-medium whitespace-nowrap text-navy-900">
                                        {{ $order->total > 0 ? '৳' . number_format($order->total) : 'Not quoted' }}
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <x-ui.badge :tone="$order->status->tone()">
                                            {{ $order->status->label() }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <x-ui.badge :tone="$order->payment_status->tone()">
                                            {{ $order->payment_status->label() }}
                                        </x-ui.badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-admin.panel>
    </div>
</x-layouts.admin>
