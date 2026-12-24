<x-layouts.admin title="Portfolio Projects">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Portfolio Projects</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Showcase completed work and client case studies.</p>
            </div>
            @can('content.manage')
                <div>
                    <x-ui.button :href="route('admin.portfolio.create')">Add Project</x-ui.button>
                </div>
            @endcan
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mt-6 overflow-hidden">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-sm">
                    <thead class="text-xs font-medium text-muted bg-surface/40">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Project</th>
                            <th scope="col" class="px-6 py-3.5">Category</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5">Link</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($items as $item)
                            <tr class="hover:bg-surface/60">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $item->title }}</div>
                                    <div class="text-xs text-muted font-mono">{{ $item->slug }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->category?->name ?? 'General' }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5">
                                        <x-ui.badge :tone="$item->is_published ? 'success' : 'neutral'">
                                            {{ $item->is_published ? 'Published' : 'Draft' }}
                                        </x-ui.badge>
                                        @if ($item->is_sample)
                                            <span class="rounded bg-amber-50 px-2 py-0.5 text-[11px] font-medium text-warning-700">Sample</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->project_url)
                                        <a href="{{ $item->project_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-brand-600 hover:text-brand-800">
                                            <span>Visit</span> <x-ui.icon name="external" class="size-3.5" />
                                        </a>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('content.manage')
                                            <a href="{{ route('admin.portfolio.edit', $item) }}" class="text-slate-400 hover:text-navy-900" title="Edit">
                                                <x-ui.icon name="pencil" class="size-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.portfolio.destroy', $item) }}" onsubmit="return confirm('Delete this project?')">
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
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-muted">
                                    No portfolio projects added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
