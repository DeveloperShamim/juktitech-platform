<x-layouts.admin title="Campaign Applications">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Campaign Applications</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Review Free Website initiative submissions and selections.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.campaign.index') }}" class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by reference, name, phone..." class="form-input w-full">
                </div>
                <div>
                    <select name="review_status" class="form-input w-full">
                        <option value="">All Review Statuses</option>
                        @foreach ($reviewStatuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('review_status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="selection_status" class="form-input w-full">
                        <option value="">All Selections</option>
                        @foreach ($selectionStatuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('selection_status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4 flex justify-end gap-2">
                    <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
                    @if (request()->hasAny(['search', 'review_status', 'selection_status']))
                        <a href="{{ route('admin.campaign.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="card mt-6 overflow-hidden">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left text-sm">
                    <thead class="text-xs font-medium text-muted bg-surface/40">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Reference</th>
                            <th scope="col" class="px-6 py-3.5">Applicant / Business</th>
                            <th scope="col" class="px-6 py-3.5">Phone</th>
                            <th scope="col" class="px-6 py-3.5">Review</th>
                            <th scope="col" class="px-6 py-3.5">Selection</th>
                            <th scope="col" class="px-6 py-3.5">Date</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($applications as $app)
                            <tr class="hover:bg-surface/60">
                                <td class="px-6 py-4 font-mono font-medium text-navy-900">{{ $app->reference }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $app->name }}</div>
                                    <div class="text-xs text-muted">{{ $app->business_name }} ({{ $app->business_type }})</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $app->phone }}</td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$app->review_status->tone()">
                                        {{ $app->review_status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$app->selection_status->tone()">
                                        {{ $app->selection_status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-xs text-muted">{{ $app->created_at?->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.campaign.show', $app) }}" class="text-slate-400 hover:text-navy-900" title="View details">
                                            <x-ui.icon name="eye" class="size-4" />
                                        </a>
                                        @can('applications.delete')
                                            <form method="POST" action="{{ route('admin.campaign.destroy', $app) }}" onsubmit="return confirm('Delete this application?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-danger-600" title="Delete">
                                                    <x-ui.icon name="trash" class="size-4" />
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-muted">
                                    No applications found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($applications->hasPages())
                <div class="border-t border-line p-4">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
