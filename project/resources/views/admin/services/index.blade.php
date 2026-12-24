<x-layouts.admin title="Services">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Services</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage development and technology service offerings.</p>
            </div>
            @can('content.manage')
                <div>
                    <x-ui.button :href="route('admin.services.create')">Add Service</x-ui.button>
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
                            <th scope="col" class="px-6 py-3.5">Service</th>
                            <th scope="col" class="px-6 py-3.5">Icon</th>
                            <th scope="col" class="px-6 py-3.5">Summary</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($services as $service)
                            <tr class="hover:bg-surface/60">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $service->title }}</div>
                                    <div class="text-xs text-muted font-mono">#{{ $service->slug }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex size-8 items-center justify-center rounded-lg bg-surface text-navy-900">
                                        <x-ui.icon :name="$service->icon ?: 'code'" class="size-4" />
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 max-w-md truncate">{{ $service->summary }}</td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$service->is_published ? 'success' : 'neutral'">
                                        {{ $service->is_published ? 'Published' : 'Draft' }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('content.manage')
                                            <a href="{{ route('admin.services.edit', $service) }}" class="text-slate-400 hover:text-navy-900" title="Edit">
                                                <x-ui.icon name="pencil" class="size-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')">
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
                                    No services added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
