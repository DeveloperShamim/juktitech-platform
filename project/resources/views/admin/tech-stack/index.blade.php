<x-layouts.admin title="Tools Strip">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Tools Strip</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Logos in the "Built with proven tools and local integrations" strip on the homepage.</p>
            </div>
            <div>
                <x-ui.button :href="route('admin.tech-stack.create')">Add Tool</x-ui.button>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-600 ring-1 ring-green-200">{{ session('success') }}</div>
        @endif

        <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($items as $item)
                <div class="card flex items-center gap-4 p-4">
                    <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl bg-surface">
                        @if ($item->icon)
                            <img src="{{ asset($item->icon) }}" alt="" class="size-7 object-contain">
                        @else
                            <span class="text-base font-bold text-brand-600">{{ mb_substr($item->name, 0, 1) }}</span>
                        @endif
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-navy-900">{{ $item->name }}</p>
                        <p class="text-xs text-muted">Order {{ $item->sort_order }} · {{ $item->is_published ? 'Shown' : 'Hidden' }}</p>
                    </div>
                    <a href="{{ route('admin.tech-stack.edit', $item) }}" class="text-slate-400 hover:text-navy-900" title="Edit"><x-ui.icon name="pencil" class="size-4" /></a>
                    <form method="POST" action="{{ route('admin.tech-stack.destroy', $item) }}" onsubmit="return confirm('Remove this tool?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-danger-600" title="Delete"><x-ui.icon name="trash" class="size-4" /></button>
                    </form>
                </div>
            @empty
                <p class="card p-8 text-center text-sm text-muted sm:col-span-2 lg:col-span-3">No tools added yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
