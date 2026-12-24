@props(['tone' => 'neutral']) {{-- neutral | brand | success | warning | danger | navy --}}
@php
    $tones = [
        'neutral' => 'bg-navy-50 text-navy-700 ring-navy-100',
        'muted' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'brand' => 'bg-brand-50 text-brand-700 ring-brand-100',
        'success' => 'bg-success-50 text-success-600 ring-green-200',
        'warning' => 'bg-warning-50 text-warning-600 ring-amber-200',
        'danger' => 'bg-danger-50 text-danger-600 ring-red-200',
        'navy' => 'bg-navy-900 text-white ring-navy-900',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset '.$tones[$tone]]) }}>{{ $slot }}</span>
