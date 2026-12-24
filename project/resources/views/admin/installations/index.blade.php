<x-layouts.admin title="Installations">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Installations</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Server setup, domain deployment, and client handover progress.</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.installations.index') }}" class="flex gap-3">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by domain, hosting provider, order #..." class="form-input flex-1">
                <select name="status" class="form-input w-48">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $val => $lbl)
                        <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
                <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.installations.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="card mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface border-b border-line text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Domain / Host</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Assigned To</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($installations as $inst)
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 font-semibold text-navy-900 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $inst->order) }}" class="hover:text-brand-600">
                                        {{ $inst->order?->order_number }}
                                    </a>
                                    <span class="block text-xs font-normal text-muted">{{ $inst->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $inst->order?->customer?->name }}</div>
                                    <div class="text-xs text-muted">{{ $inst->order?->customer?->phone }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $inst->domain ?: 'Not assigned yet' }}</div>
                                    <div class="text-xs text-muted">{{ $inst->hosting_provider ?: 'Hosting not configured' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :tone="$inst->status->tone()">
                                        {{ $inst->status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-xs text-muted whitespace-nowrap">
                                    {{ $inst->assignee?->name ?? 'Unassigned' }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.installations.show', $inst) }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-800">
                                        <x-ui.icon name="wrench" class="size-4" /> Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-muted">
                                    No installations recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($installations->hasPages())
                <div class="border-t border-line p-4">
                    {{ $installations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
