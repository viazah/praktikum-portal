@php
    $links = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Profil', 'route' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'programs'],
        ['label' => 'Berita', 'route' => 'news.index'],
        ['label' => 'Fasilitas', 'route' => 'facilities'],
    ];
@endphp
<div class="bg-primary-container text-on-primary-container">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-xs sm:px-6 lg:px-8">
        <div class="flex items-center gap-5">
            <a class="hidden items-center gap-2 sm:flex" href="tel:+622150821945"><span class="text-accent">☎</span> (021) 5082-1945</a>
            <a class="items-center gap-2" href="mailto:humas@uri.ac.id"><span class="text-accent">✉</span> humas@uri.ac.id</a>
        </div>
        <div class="flex items-center gap-4">
            <a class="hidden transition hover:text-white sm:inline" href="#sistem-informasi">SIAKAD</a>
            <a class="hidden transition hover:text-white sm:inline" href="#sistem-informasi">Perpustakaan</a>
            <a class="font-bold text-accent transition hover:underline" href="#sistem-informasi">Portal Admin</a>
        </div>
    </div>
</div>
<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 border-b-2 border-accent bg-primary text-white">
    <div class="mx-auto flex min-h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="Universitas Republik Indonesia — Beranda">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-accent font-display text-2xl font-bold text-primary">URI</span>
            <span class="flex min-w-0 flex-col">
                <span class="truncate font-display text-lg font-bold leading-tight sm:text-xl">UNIVERSITAS REPUBLIK INDONESIA</span>
                <span class="hidden text-xs text-on-primary-container sm:block">Unggul, Berintegritas, Mengabdi untuk Bangsa</span>
            </span>
        </a>
        <nav aria-label="Navigasi utama" class="hidden items-center gap-6 lg:flex">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @class([
                    'border-b-2 py-2 text-sm font-bold transition-colors',
                    'border-accent text-accent' => request()->routeIs($link['route']) || ($link['route'] === 'news.index' && request()->routeIs('news.show')),
                    'border-transparent text-white hover:text-accent' => ! request()->routeIs($link['route']) && ! ($link['route'] === 'news.index' && request()->routeIs('news.show')),
                ])>{{ $link['label'] }}</a>
            @endforeach
        </nav>
        <div class="hidden lg:block">
            <a href="{{ route('programs') }}" class="inline-flex items-center rounded bg-accent px-4 py-2.5 text-sm font-bold text-primary transition hover:brightness-95">Jelajahi Kampus</a>
        </div>
        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Buka navigasi" class="flex h-11 w-11 items-center justify-center rounded border border-white/30 text-white transition hover:bg-primary-container lg:hidden">
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
            <svg x-cloak x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" /></svg>
        </button>
    </div>
    <nav id="mobile-menu" x-cloak x-show="open" x-transition.origin.top @click.outside="open = false" aria-label="Navigasi mobile" class="border-t border-white/15 bg-primary px-4 pb-4 pt-2 lg:hidden">
        <div class="mx-auto flex max-w-7xl flex-col">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @click="open = false" @class([
                    'border-b border-white/10 px-2 py-3 text-sm font-bold',
                    'text-accent' => request()->routeIs($link['route']) || ($link['route'] === 'news.index' && request()->routeIs('news.show')),
                    'text-white' => ! request()->routeIs($link['route']) && ! ($link['route'] === 'news.index' && request()->routeIs('news.show')),
                ])>{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ route('programs') }}" @click="open = false" class="mt-3 rounded bg-accent px-4 py-3 text-center text-sm font-bold text-primary">Jelajahi Kampus</a>
        </div>
    </nav>
</header>
