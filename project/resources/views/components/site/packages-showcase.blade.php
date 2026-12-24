@props(['packages', 'compact' => false, 'product' => null])
@php
    $packagesList = array_values($packages);
    $defaultIndex = collect($packagesList)->search(fn ($p) => ! empty($p['highlighted']));
    $defaultIndex = $defaultIndex !== false ? $defaultIndex : 0;
@endphp

<div>
    {{-- Mobile (< md): 3 side-by-side selectable tier cards + full-width active plan details --}}
    <div class="md:hidden" x-data="{ active: {{ $defaultIndex }} }">
        <div class="grid grid-cols-3 gap-2">
            @foreach ($packagesList as $i => $package)
                @php $hot = ! empty($package['highlighted']); @endphp
                <button
                    type="button"
                    @click="active = {{ $i }}"
                    :class="active === {{ $i }}
                        ? 'bg-brand-600 text-white ring-2 ring-brand-700 shadow-glow'
                        : 'bg-white text-navy-900 ring-1 ring-line/80 hover:ring-brand-600/30'"
                    class="relative flex flex-col items-start justify-between rounded-2xl p-3 text-left transition duration-200"
                >
                    @if ($hot)
                        <span :class="active === {{ $i }} ? 'bg-white text-brand-600' : 'bg-brand-600 text-white'" class="mb-1.5 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[0.625rem] font-semibold">
                            {{ __('Popular') }}
                        </span>
                    @endif
                    <span class="text-xs font-semibold tracking-tight" :class="active === {{ $i }} ? 'text-white' : 'text-navy-900'">
                        {{ __($package['name']) }}
                    </span>
                    <span class="mt-2 text-lg leading-none font-bold tracking-tight" :class="active === {{ $i }} ? 'text-white' : 'text-navy-900'">
                        ৳{{ number_format($package['price']) }}
                    </span>
                    <span class="mt-1 text-[0.625rem] font-medium" :class="active === {{ $i }} ? 'text-white/65' : 'text-muted'">
                        {{ __('one-time') }}
                    </span>
                </button>
            @endforeach
        </div>

        <div class="mt-3">
            @foreach ($packagesList as $i => $package)
                <div x-show="active === {{ $i }}" @if ($i !== $defaultIndex) x-cloak @endif>
                    <x-site.package-card :package="$package" :compact="$compact" :product="$product" />
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tablet & Desktop (>= md): Full 3-column side-by-side cards --}}
    <div class="hidden md:grid md:auto-rows-fr md:grid-cols-3 md:items-stretch md:gap-4 lg:gap-6">
        @foreach ($packagesList as $i => $package)
            <div class="grid h-full" data-reveal data-reveal-delay="{{ $i * 90 }}">
                <x-site.package-card :package="$package" :compact="$compact" :product="$product" />
            </div>
        @endforeach
    </div>
</div>
