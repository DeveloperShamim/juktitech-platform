<x-layouts.admin title="Featured Projects">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Featured Projects</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">The stacked project cards on the homepage and at the top of the Portfolio page.</p>
            </div>
            <div>
                <x-ui.button :href="route('admin.featured-projects.create')">Add Project</x-ui.button>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-600 ring-1 ring-green-200">{{ session('success') }}</div>
        @endif

        <div class="card mt-6 overflow-hidden">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left text-sm">
                    <thead class="bg-surface/40 text-xs font-medium text-muted">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Project</th>
                            <th scope="col" class="px-6 py-3.5">Type</th>
                            <th scope="col" class="px-6 py-3.5">Industry</th>
                            <th scope="col" class="px-6 py-3.5">Order</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($projects as $project)
                            <tr class="hover:bg-surface/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="h-10 w-16 shrink-0 overflow-hidden rounded-lg ring-1 ring-line" style="background-color: {{ $project->color }}">
                                            @if ($project->image)<img src="{{ asset($project->image) }}" alt="" class="h-full w-full object-cover object-top">@endif
                                        </span>
                                        <div>
                                            <div class="font-medium text-navy-900">{{ $project->name }}</div>
                                            <div class="text-xs text-muted">{{ $project->url }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$project->type === 'product' ? 'brand' : 'navy'">{{ $project->type === 'product' ? 'Ready-made' : 'Client' }}</x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $project->getTranslation('industry', 'en', false) }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $project->sort_order }}</td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$project->is_published ? 'success' : 'neutral'">{{ $project->is_published ? 'Published' : 'Hidden' }}</x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.featured-projects.edit', $project) }}" class="text-slate-400 hover:text-navy-900" title="Edit"><x-ui.icon name="pencil" class="size-4" /></a>
                                        <form method="POST" action="{{ route('admin.featured-projects.destroy', $project) }}" onsubmit="return confirm('Delete this project card?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-danger-600" title="Delete"><x-ui.icon name="trash" class="size-4" /></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-12 text-center text-sm text-muted">No featured projects yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
