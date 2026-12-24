@props(['project', 'small' => false, 'eager' => false])
{{-- Screenshot of a showcase project in a slim browser frame. Falls back to a branded placeholder until the image is added to public/images/work. --}}
@php
    $src = $small ? ($project['image_small'] ?? $project['image']) : $project['image'];
    $hasImage = $src && file_exists(public_path($src));
    $host = parse_url($project['url'], PHP_URL_HOST);
@endphp
<figure {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl bg-white ring-1 ring-black/5']) }}>
    <div class="flex items-center gap-1.5 bg-navy-50 px-3 py-2" aria-hidden="true">
        <span class="size-2 rounded-full bg-[#ff5f57]"></span>
        <span class="size-2 rounded-full bg-[#febc2e]"></span>
        <span class="size-2 rounded-full bg-[#28c840]"></span>
        <span class="ml-2 flex h-4 flex-1 items-center rounded-full bg-white px-2 text-[0.625rem] leading-none text-muted">{{ $host }}</span>
    </div>
    @if ($hasImage)
        <img src="{{ asset($src) }}" alt="{{ __(':name website', ['name' => $project['name']]) }}" width="{{ $small ? 720 : 1440 }}" height="{{ $small ? 450 : 900 }}"
             loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" class="block aspect-[16/10] h-auto w-full object-cover object-top">
    @else
        <div class="relative flex aspect-[16/10] items-center justify-center overflow-hidden bg-navy-900">
            <div class="bg-grid absolute inset-0" aria-hidden="true"></div>
            <div class="glow-orange absolute -right-16 -bottom-16 size-64 opacity-70" aria-hidden="true"></div>
            <div class="relative text-center">
                <p class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ $project['name'] }}</p>
                <p class="mt-1 text-sm text-white/50">{{ $host }}</p>
            </div>
        </div>
    @endif
</figure>
