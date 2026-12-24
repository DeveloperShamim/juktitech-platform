<x-layouts.admin title="Products">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Products</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage ready-made software catalog and features.</p>
            </div>
            @can('products.manage')
                <div>
                    <x-ui.button :href="route('admin.products.create')">Add Product</x-ui.button>
                </div>
            @endcan
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products..." class="form-input w-full">
                </div>
                <div>
                    <select name="category_id" class="form-input w-full">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="status" class="form-input w-full">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4 flex justify-end gap-2">
                    <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
                    @if (request()->hasAny(['search', 'category_id', 'status']))
                        <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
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
                            <th scope="col" class="px-6 py-3.5">Name</th>
                            <th scope="col" class="px-6 py-3.5">Category</th>
                            <th scope="col" class="px-6 py-3.5">Starting Price</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5">Flags</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($products as $product)
                            <tr class="hover:bg-surface/60">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $product->name }}</div>
                                    <div class="text-xs text-muted font-mono">/products/{{ $product->slug }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                                <td class="px-6 py-4 font-medium text-navy-900">
                                    {{ $product->starting_price > 0 ? '৳' . number_format($product->starting_price) : 'Contact' }}
                                </td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$product->status->value === 'published' ? 'success' : ($product->status->value === 'draft' ? 'neutral' : 'warning')">
                                        {{ $product->status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-1.5">
                                        @if ($product->is_featured)
                                            <span class="rounded bg-brand-50 px-2 py-0.5 text-[11px] font-medium text-brand-700">Featured</span>
                                        @endif
                                        @if ($product->is_sample)
                                            <span class="rounded bg-amber-50 px-2 py-0.5 text-[11px] font-medium text-warning-700">Sample</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($product->demo_url)
                                            <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-navy-900" title="Live Demo">
                                                <x-ui.icon name="external" class="size-4" />
                                            </a>
                                        @endif
                                        @can('products.manage')
                                            <a href="{{ route('admin.products.edit', $product) }}" class="text-slate-400 hover:text-navy-900" title="Edit">
                                                <x-ui.icon name="pencil" class="size-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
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
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-muted">
                                    No products found matching the criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($products->hasPages())
                <div class="border-t border-line p-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
