@props(['eyebrow' => null, 'title', 'text' => null, 'align' => 'center', 'tone' => 'dark'])
<div {{ $attributes->merge(['class' => 'max-w-3xl '.($align === 'center' ? 'mx-auto text-center' : '')]) }} data-reveal>
    @if ($eyebrow)
        <p class="eyebrow {{ $tone === 'light' ? 'eyebrow-dark' : '' }}">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-5 text-[2rem] leading-[1.08] sm:text-5xl {{ $tone === 'light' ? '!text-white' : '' }}">{{ $title }}</h2>
    @if ($text)
        <p class="mt-5 text-base leading-relaxed sm:text-lg {{ $tone === 'light' ? 'text-white/60' : 'text-muted' }} {{ $align === 'center' ? 'mx-auto max-w-2xl' : 'max-w-2xl' }}">{{ $text }}</p>
    @endif
</div>
