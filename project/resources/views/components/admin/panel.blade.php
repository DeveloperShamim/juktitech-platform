@props(['title', 'action' => null])
<section {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <header class="flex items-center justify-between gap-4 px-6 pt-5 pb-3">
        <h2 class="text-base">{{ $title }}</h2>
        {{ $action ?? '' }}
    </header>
    {{ $slot }}
</section>
