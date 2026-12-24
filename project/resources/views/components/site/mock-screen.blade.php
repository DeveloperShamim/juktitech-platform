@props(['variant' => 'dashboard', 'label' => null])
{{--
    Illustrative product visual drawn with HTML/CSS (no image files, no real data).
    Replaced by real uploaded screenshots once products have images in the admin.
    Variants: dashboard | store | site
--}}
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-line bg-white']) }} role="img" aria-label="{{ $label ?? __('Illustrative software interface preview') }}">
    <div class="flex items-center gap-1.5 border-b border-line bg-surface px-3 py-2">
        <span class="size-2 rounded-full bg-slate-300"></span>
        <span class="size-2 rounded-full bg-slate-300"></span>
        <span class="size-2 rounded-full bg-slate-300"></span>
        <span class="ml-2 h-3.5 flex-1 rounded-full bg-white ring-1 ring-line"></span>
    </div>

    @if ($variant === 'dashboard')
        <div class="flex aspect-[16/10]">
            <div class="hidden w-[21%] flex-col gap-2.5 border-r border-line bg-white p-3 sm:flex sm:p-4">
                <span class="mb-2 size-6 rounded-full bg-navy-900"></span>
                <span class="h-5 rounded-full bg-brand-600"></span>
                @foreach ([70, 85, 60, 75, 55, 80] as $w)
                    <span class="h-2.5 rounded-full bg-slate-200" style="width: {{ $w }}%"></span>
                @endforeach
            </div>
            <div class="flex flex-1 flex-col gap-3 bg-surface p-3 sm:p-4">
                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                    @foreach (['bg-brand-600', 'bg-navy-900', 'bg-success-600'] as $dot)
                        <div class="rounded-xl bg-white p-2.5 sm:p-3.5">
                            <span class="block size-4 rounded-full {{ $dot }} opacity-90 sm:size-5"></span>
                            <span class="mt-2 block h-2 w-1/2 rounded bg-slate-200"></span>
                            <span class="mt-1.5 block h-3 w-3/4 rounded bg-navy-900/80"></span>
                        </div>
                    @endforeach
                </div>
                <div class="grid flex-1 grid-cols-5 gap-2 sm:gap-3">
                    <div class="col-span-3 flex flex-col rounded-xl bg-white p-3 sm:p-4">
                        <span class="h-2.5 w-1/3 rounded bg-slate-200"></span>
                        <div class="mt-3 flex flex-1 items-end gap-[6%]">
                            @foreach ([38, 55, 44, 70, 58, 82, 66, 92] as $i => $h)
                                <span class="flex-1 rounded-t-md {{ $i >= 5 ? 'bg-brand-600' : 'bg-slate-200' }}" style="height: {{ $h }}%"></span>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-span-2 flex flex-col gap-2 rounded-xl bg-white p-3 sm:p-4">
                        <span class="h-2.5 w-1/2 rounded bg-slate-200"></span>
                        @foreach (['bg-success-600', 'bg-brand-600', 'bg-warning-600', 'bg-brand-600'] as $dot)
                            <div class="flex items-center gap-2">
                                <span class="size-2 rounded-full {{ $dot }}"></span>
                                <span class="h-2 flex-1 rounded bg-slate-200"></span>
                                <span class="h-2 w-1/5 rounded bg-slate-300"></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @elseif ($variant === 'store')
        <div class="flex aspect-[16/10] flex-col overflow-hidden bg-white">
            <div class="flex items-center justify-between border-b border-line px-4 py-2.5">
                <span class="h-3 w-16 rounded bg-navy-900"></span>
                <div class="flex gap-2">
                    <span class="h-2 w-8 rounded bg-slate-200"></span>
                    <span class="h-2 w-8 rounded bg-slate-200"></span>
                    <span class="h-2 w-8 rounded bg-slate-200"></span>
                </div>
                <span class="size-4 rounded bg-brand-600"></span>
            </div>
            <div class="mx-4 mt-3 flex items-center justify-between rounded-lg bg-navy-900 px-4 py-4">
                <div class="w-1/2 space-y-1.5">
                    <span class="block h-2.5 w-4/5 rounded bg-white/90"></span>
                    <span class="block h-2 w-3/5 rounded bg-white/30"></span>
                    <span class="mt-2 block h-4 w-14 rounded bg-brand-500"></span>
                </div>
                <span class="size-12 rounded-lg bg-white/10"></span>
            </div>
            <div class="grid flex-1 grid-cols-4 gap-2.5 p-4">
                @foreach (['bg-brand-50', 'bg-navy-50', 'bg-brand-50', 'bg-navy-50'] as $tile)
                    <div class="flex flex-col gap-1.5">
                        <span class="flex-1 rounded-lg {{ $tile }}"></span>
                        <span class="h-2 w-4/5 rounded bg-slate-200"></span>
                        <span class="h-2 w-2/5 rounded bg-navy-900/80"></span>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="flex aspect-[16/10] flex-col overflow-hidden bg-white">
            <div class="flex items-center justify-between border-b border-line px-4 py-2.5">
                <span class="h-3 w-14 rounded bg-navy-900"></span>
                <div class="flex items-center gap-2">
                    <span class="h-2 w-7 rounded bg-slate-200"></span>
                    <span class="h-2 w-7 rounded bg-slate-200"></span>
                    <span class="h-4 w-10 rounded bg-brand-600"></span>
                </div>
            </div>
            <div class="grid min-h-0 flex-1 grid-cols-2 items-center gap-4 bg-surface px-5">
                <div class="space-y-2">
                    <span class="block h-3 w-full rounded bg-navy-900"></span>
                    <span class="block h-3 w-3/4 rounded bg-navy-900"></span>
                    <span class="block h-2 w-full rounded bg-slate-300"></span>
                    <span class="block h-2 w-2/3 rounded bg-slate-300"></span>
                    <span class="mt-1 block h-4 w-16 rounded bg-brand-600"></span>
                </div>
                <span class="h-4/5 rounded-lg border border-line bg-white shadow-card"></span>
            </div>
            <div class="grid grid-cols-3 gap-2.5 p-4">
                @for ($i = 0; $i < 3; $i++)
                    <div class="space-y-1.5 rounded-lg border border-line p-2">
                        <span class="block size-3 rounded bg-brand-200"></span>
                        <span class="block h-2 w-4/5 rounded bg-slate-200"></span>
                    </div>
                @endfor
            </div>
        </div>
    @endif
</div>
