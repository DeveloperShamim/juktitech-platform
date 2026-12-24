@props([
    'href' => null,
    'variant' => 'primary', // primary | secondary | navy | ghost | light | outline-light | danger
    'size' => 'md',         // sm | md | lg
    'icon' => null,         // trailing icon name
    'iconLeft' => null,
    'external' => false,
])
@php
    $base = 'group inline-flex items-center justify-center gap-2 rounded-full font-medium whitespace-nowrap transition duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:pointer-events-none';
    $sizes = [
        'sm' => 'h-9 px-4 text-sm',
        'md' => 'h-11 px-6 text-[0.9375rem]',
        'lg' => 'h-13 px-7 text-base',
    ];
    $variants = [
        'primary' => 'bg-brand-600 text-white hover:bg-brand-700 hover:shadow-glow active:bg-brand-700',
        'navy' => 'bg-brand-600 text-white hover:bg-brand-700 hover:shadow-glow',
        'secondary' => 'bg-white text-navy-900 ring-1 ring-inset ring-line hover:bg-navy-50',
        'ghost' => 'text-navy-900 hover:bg-navy-50',
        'light' => 'bg-white text-navy-900 hover:bg-brand-50',
        'outline-light' => 'border border-white/25 text-white hover:border-white/50 hover:bg-white/10',
        'danger' => 'bg-danger-600 text-white hover:bg-red-700',
    ];
    $classes = $base.' '.$sizes[$size].' '.$variants[$variant];
    $iconClass = in_array($icon, ['arrow-right', 'arrow-up-right', 'external'], true)
        ? 'size-[1.125rem] transition-transform duration-200 group-hover:translate-x-0.5'.($icon !== 'arrow-right' ? ' group-hover:-translate-y-0.5' : '')
        : 'size-[1.125rem]';
@endphp
@if ($href)
    <a href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif {{ $attributes->merge(['class' => $classes]) }}>
        @if ($iconLeft)<x-ui.icon :name="$iconLeft" class="size-[1.125rem]" />@endif
        {{ $slot }}
        @if ($icon)<x-ui.icon :name="$icon" :class="$iconClass" />@endif
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>
        @if ($iconLeft)<x-ui.icon :name="$iconLeft" class="size-[1.125rem]" />@endif
        {{ $slot }}
        @if ($icon)<x-ui.icon :name="$icon" :class="$iconClass" />@endif
    </button>
@endif
