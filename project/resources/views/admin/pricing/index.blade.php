<x-layouts.admin title="Pricing Packages">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Pricing Packages</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage software package prices, billing notes, and highlights.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @foreach ($packages as $pkg)
                <div class="card p-6 flex flex-col justify-between {{ $pkg->is_highlighted ? 'ring-2 ring-brand-500 shadow-lift' : '' }}">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-lg text-navy-900 uppercase tracking-wide">{{ $pkg->name }}</span>
                            @if ($pkg->is_highlighted)
                                <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700">Popular</span>
                            @endif
                        </div>
                        <p class="mt-2 text-sm text-muted">{{ $pkg->summary }}</p>

                        <div class="mt-6">
                            <span class="text-3xl font-extrabold text-navy-900">৳{{ number_format($pkg->price) }}</span>
                            @if ($pkg->billing_note)
                                <span class="text-xs text-muted block mt-0.5">{{ $pkg->billing_note }}</span>
                            @endif
                        </div>

                        <div class="mt-6 border-t border-line pt-4">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Features included:</p>
                            <ul class="mt-2 space-y-1.5 text-sm text-slate-600">
                                @foreach ($pkg->items as $item)
                                    <li class="flex items-center gap-2">
                                        <x-ui.icon name="check" class="size-4 text-brand-600" />
                                        <span>{{ $item->title }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-line pt-4 flex items-center justify-between">
                        <span class="text-xs text-muted">
                            Status: <strong class="{{ $pkg->is_visible ? 'text-success-600' : 'text-slate-400' }}">{{ $pkg->is_visible ? 'Visible' : 'Hidden' }}</strong>
                        </span>
                        @can('pricing.manage')
                            <a href="{{ route('admin.pricing.edit', $pkg) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 hover:text-brand-800">
                                <x-ui.icon name="pencil" class="size-4" /> Edit
                            </a>
                        @endcan
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
