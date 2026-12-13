@props(['news'])
<article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface transition-colors duration-150 hover:border-primary">
    <a href="{{ route('news.show', $news['slug']) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
        <img src="{{ $news['image'] }}" alt="{{ $news['alt'] }}" loading="lazy" class="h-48 w-full object-cover transition duration-300 hover:scale-[1.02]">
    </a>
    <div class="flex flex-1 flex-col gap-3 p-5">
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-primary-soft px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-primary">{{ $news['category'] }}</span>
            <time class="text-xs text-on-surface-variant">{{ $news['short_date'] }}</time>
        </div>
        <h3 class="font-display text-xl font-bold leading-snug text-on-surface">
            <a href="{{ route('news.show', $news['slug']) }}" class="hover:text-primary">{{ $news['title'] }}</a>
        </h3>
        <p class="text-sm leading-6 text-on-surface-variant">{{ $news['excerpt'] }}</p>
        <a href="{{ route('news.show', $news['slug']) }}" class="mt-auto inline-flex items-center gap-2 pt-2 text-sm font-bold text-primary">Baca berita <span aria-hidden="true">→</span></a>
    </div>
</article>
