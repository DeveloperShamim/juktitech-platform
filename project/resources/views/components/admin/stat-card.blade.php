@props(['label', 'value', 'icon', 'hint' => null, 'tone' => 'brand'])
@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-600',
        'navy' => 'bg-navy-50 text-navy-900',
        'success' => 'bg-success-50 text-success-600',
        'warning' => 'bg-warning-50 text-warning-600',
    ];
@endphp
<div class="card p-6">
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-muted">{{ $label }}</p>
        <span class="inline-flex size-10 items-center justify-center rounded-full {{ $tones[$tone] }}"><x-ui.icon :name="$icon" class="size-[1.125rem]" /></span>
    </div>
    <p class="mt-2 text-[1.75rem] leading-none font-medium tracking-tight text-navy-900">{{ $value }}</p>
    @if ($hint)<p class="mt-2 text-xs text-muted">{{ $hint }}</p>@endif
</div>
