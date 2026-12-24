<x-layouts.admin title="Customizations">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Customizations</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage custom feature requests, quotes, approval, and development status.</p>
            </div>
            @can('delivery.manage')
                <div>
                    <x-ui.button :href="route('admin.customizations.create')" icon="plus">New Custom Request</x-ui.button>
                </div>
            @endcan
        </div>

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.customizations.index') }}" class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search title, requirements, customer..." class="form-input w-full">
                </div>
                <div>
                    <select name="approval_status" class="form-input w-full">
                        <option value="">All Approval Statuses</option>
                        @foreach ($approvalStatuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('approval_status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <select name="dev_status" class="form-input w-full">
                        <option value="">All Dev Statuses</option>
                        @foreach ($devStatuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('dev_status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
                    @if (request()->hasAny(['search', 'approval_status', 'dev_status']))
                        <a href="{{ route('admin.customizations.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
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
                            <th class="px-6 py-3.5">Request</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Quote</th>
                            <th class="px-6 py-3.5">Approval</th>
                            <th class="px-6 py-3.5">Dev Status</th>
                            <th class="px-6 py-3.5">Assigned To</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($requests as $req)
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 font-semibold text-navy-900">
                                    <a href="{{ route('admin.customizations.show', $req) }}" class="hover:text-brand-600 block">
                                        {{ $req->title }}
                                    </a>
                                    <span class="text-xs font-normal text-muted">{{ $req->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $req->customer?->name }}</div>
                                    <div class="text-xs text-muted">{{ $req->customer?->phone }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-navy-900 whitespace-nowrap">
                                    {{ $req->quoted_amount ? '৳' . number_format($req->quoted_amount) : 'Not quoted' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :tone="$req->approval_status->tone()">
                                        {{ $req->approval_status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-ui.badge :tone="$req->dev_status->tone()">
                                        {{ $req->dev_status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-xs text-muted whitespace-nowrap">
                                    {{ $req->assignee?->name ?? 'Unassigned' }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.customizations.show', $req) }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-800">
                                        <x-ui.icon name="eye" class="size-4" /> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-muted">
                                    No customization requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($requests->hasPages())
                <div class="border-t border-line p-4">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
