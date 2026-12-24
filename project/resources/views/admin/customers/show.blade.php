<x-layouts.admin title="Customer Profile">
    <div class="mx-auto max-w-5xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('admin.customers.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to customers</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">{{ $customer->name }}</h1>
            </div>
            @can('customers.manage')
                <div>
                    <x-ui.button :href="route('admin.customers.edit', $customer)" variant="secondary" icon="pencil">Edit Profile</x-ui.button>
                </div>
            @endcan
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Profile Card --}}
            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="font-semibold text-navy-900">Contact Information</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        <div>
                            <span class="text-xs text-slate-400 block">Business</span>
                            <span class="font-medium text-navy-900">{{ $customer->business_name ?: 'None' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Phone</span>
                            <a href="tel:{{ $customer->phone }}" class="font-medium text-brand-600">{{ $customer->phone }}</a>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Email</span>
                            @if ($customer->email)
                                <a href="mailto:{{ $customer->email }}" class="font-medium text-brand-600">{{ $customer->email }}</a>
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Address</span>
                            <span class="text-slate-700 leading-relaxed">{{ $customer->address ?: 'None' }}</span>
                        </div>
                    </div>
                </div>

                @if ($customer->notes)
                    <div class="card p-6">
                        <h2 class="text-xs font-semibold uppercase text-slate-400">Notes</h2>
                        <p class="mt-2 text-sm text-slate-700 whitespace-pre-line">{{ $customer->notes }}</p>
                    </div>
                @endif
            </div>

            {{-- Activity & History --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Orders List --}}
                <div class="card overflow-hidden">
                    <div class="px-6 py-4 border-b border-line bg-surface/50 flex items-center justify-between">
                        <span class="font-semibold text-navy-900">Orders ({{ $customer->orders->count() }})</span>
                        @can('orders.manage')
                            <a href="{{ route('admin.orders.create') }}" class="text-xs font-medium text-brand-600 hover:text-brand-800">+ New Order</a>
                        @endcan
                    </div>

                    <div class="divide-y divide-line text-sm">
                        @forelse ($customer->orders as $order)
                            <div class="p-6 flex items-center justify-between hover:bg-surface/50">
                                <div>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-navy-900 hover:text-brand-600">
                                        {{ $order->order_number }}
                                    </a>
                                    <div class="text-xs text-muted mt-0.5">
                                        {{ $order->items->first()?->description }} · {{ $order->created_at->format('M d, Y') }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-navy-900">৳{{ number_format($order->total) }}</div>
                                    <div class="mt-1 flex items-center gap-1.5 justify-end">
                                        <x-ui.badge :tone="$order->status->tone()">{{ $order->status->label() }}</x-ui.badge>
                                        <x-ui.badge :tone="$order->payment_status->tone()">{{ $order->payment_status->label() }}</x-ui.badge>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="p-6 text-sm text-muted">No orders placed by this customer yet.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Campaign / Inquiries --}}
                @if ($customer->campaignApplications->count() > 0 || $customer->contactMessages->count() > 0)
                    <div class="card p-6 space-y-4">
                        <h2 class="font-semibold text-navy-900">Inquiries & Applications</h2>
                        <div class="divide-y divide-line text-sm">
                            @foreach ($customer->campaignApplications as $app)
                                <div class="py-2.5 flex items-center justify-between">
                                    <div>
                                        <a href="{{ route('admin.campaign.show', $app) }}" class="font-medium text-brand-600 hover:underline">Campaign: {{ $app->reference }}</a>
                                        <span class="text-xs text-muted ml-2">{{ $app->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <x-ui.badge :tone="$app->review_status->tone()">{{ $app->review_status->label() }}</x-ui.badge>
                                </div>
                            @endforeach
                            @foreach ($customer->contactMessages as $msg)
                                <div class="py-2.5 flex items-center justify-between">
                                    <div>
                                        <a href="{{ route('admin.messages.show', $msg) }}" class="font-medium text-brand-600 hover:underline">Message: {{ $msg->subject }}</a>
                                        <span class="text-xs text-muted ml-2">{{ $msg->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <x-ui.badge :tone="$msg->status->tone()">{{ $msg->status->label() }}</x-ui.badge>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
