<footer id="sistem-informasi" class="border-t-4 border-accent bg-primary text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
        <div class="flex flex-col gap-4 lg:col-span-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded bg-accent font-display text-lg font-bold text-primary">URI</span>
                <span class="font-display text-lg font-bold leading-tight">UNIVERSITAS REPUBLIK INDONESIA</span>
            </a>
        </div>
        <div class="lg:col-span-5">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-accent">Tautan Situs</h2>
            @if ($siteLinks->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($siteLinks->groupBy(fn ($link) => $link->group ?: 'Sistem Informasi') as $group => $links)
                        <section>
                            <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-on-primary-container">{{ $group }}</h3>
                            <ul class="space-y-2 text-sm text-on-primary-container">
                                @foreach ($links as $link)
                                    <li><a class="hover:text-white" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ $link->label }}</a></li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-on-primary-container">Belum ada tautan yang dipublikasikan.</p>
            @endif
        </div>
        <div class="lg:col-span-3">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-accent">Jelajahi</h2>
            <ul class="space-y-2 text-sm text-on-primary-container">
                <li><a class="hover:text-white" href="{{ route('profile') }}">Profil</a></li>
                <li><a class="hover:text-white" href="{{ route('programs') }}">Program Studi</a></li>
                <li><a class="hover:text-white" href="{{ route('facilities') }}">Fasilitas</a></li>
                <li><a class="hover:text-white" href="{{ route('news.index') }}">Berita Kampus</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 bg-primary-container">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 text-xs text-on-primary-container sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <span>© {{ now()->year }} Universitas Republik Indonesia.</span>
            <span>Portal Resmi Universitas Republik Indonesia</span>
        </div>
    </div>
</footer>
