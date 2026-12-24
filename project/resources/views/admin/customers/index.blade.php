<x-layouts.admin title="Customers">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Customers</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Client profiles, contact details, and purchase history.</p>
            </div>
            @can('customers.manage')
                <div>
                    <x-ui.button :href="route('admin.customers.create')" icon="plus">Add Customer</x-ui.button>
                </div>
            @endcan
        </div>

        {{-- Search --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-3">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, business, phone, email..." class="form-input flex-1">
                <x-ui.button type="submit" variant="secondary">Search</x-ui.button>
                @if (request('search'))
                    <a href="{{ route('admin.customers.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="card mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface border-b border-line text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Business</th>
                            <th class="px-6 py-3.5">Contact</th>
                            <th class="px-6 py-3.5 text-center">Orders</th>
                            <th class="px-6 py-3.5">Created</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 font-semibold text-navy-900 whitespace-nowrap">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="hover:text-brand-600">
                                        {{ $customer->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $customer->business_name ?: '—' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    <div>{{ $customer->phone }}</div>
                                    @if ($customer->email)
                                        <div class="text-xs text-muted">{{ $customer->email }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-navy-900">
                                    {{ $customer->orders_count }}
                                </td>
                                <td class="px-6 py-4 text-xs text-muted whitespace-nowrap">
                                    {{ $customer->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-sm font-medium text-brand-600 hover:text-brand-800">View</a>
                                        @can('customers.manage')
                                            <a href="{{ route('admin.customers.edit', $customer) }}" class="text-sm font-medium text-slate-600 hover:text-navy-900">Edit</a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-muted">
                                    No customers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="border-t border-line p-4">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
