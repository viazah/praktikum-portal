@props(['eyebrow', 'title', 'description' => null, 'link' => null, 'linkLabel' => 'Lihat selengkapnya'])
<div {{ $attributes->class('flex flex-col gap-3 border-b border-outline-variant pb-5 sm:flex-row sm:items-end sm:justify-between') }}>
    <div class="max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-[0.16em] text-primary">{{ $eyebrow }}</span>
        <h2 class="mt-1 font-display text-3xl font-bold leading-tight text-on-surface sm:text-4xl">{{ $title }}</h2>
        @if ($description)
            <p class="mt-3 max-w-2xl text-sm leading-6 text-on-surface-variant sm:text-base">{{ $description }}</p>
        @endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-primary hover:underline">{{ $linkLabel }} <span aria-hidden="true">→</span></a>
    @endif
</div>
