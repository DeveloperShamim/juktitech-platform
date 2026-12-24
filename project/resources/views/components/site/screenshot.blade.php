@props(['src', 'alt', 'small' => null, 'eager' => false, 'width' => 1600, 'height' => 1000])
{{-- A real product screenshot inside a simple browser frame. --}}
<figure {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-line bg-white']) }}>
    <div class="flex items-center gap-1.5 border-b border-line bg-surface px-3 py-2" aria-hidden="true">
        <span class="size-2 rounded-full bg-slate-300"></span>
        <span class="size-2 rounded-full bg-slate-300"></span>
        <span class="size-2 rounded-full bg-slate-300"></span>
        <span class="ml-2 h-3.5 flex-1 rounded-full bg-white ring-1 ring-line"></span>
    </div>
    <img src="{{ asset($src) }}"
         @if ($small) srcset="{{ asset($small) }} 800w, {{ asset($src) }} 1600w" sizes="(min-width: 1024px) 60vw, 100vw" @endif
         alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
         loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" @if ($eager) fetchpriority="high" @endif
         class="block h-auto w-full">
</figure>
