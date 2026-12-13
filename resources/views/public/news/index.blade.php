@extends('layouts.public')

@section('title', 'Berita & Artikel — Universitas Republik Indonesia')

@section('content')
<section class="border-b border-outline-variant bg-surface py-8 sm:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><span class="font-bold text-primary">Berita & Artikel</span></nav>
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Kabar Kampus</p><h1 class="mt-2 font-display text-4xl font-bold leading-tight sm:text-5xl">Pusat Berita Universitas</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-on-surface-variant">Ikuti kabar terbaru seputar kegiatan akademik, riset, dan kehidupan kampus.</p></div>
            <form method="GET" action="{{ route('news.index') }}" class="grid w-full gap-3 sm:grid-cols-[1fr_auto_auto] lg:max-w-2xl">
                <label class="sr-only" for="news-search">Cari berita</label>
                <input id="news-search" type="search" name="q" value="{{ $query }}" placeholder="Cari judul atau topik berita..." class="min-w-0 rounded border border-outline-variant bg-white px-4 py-3 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                <label class="sr-only" for="news-category">Pilih kategori</label>
                <select id="news-category" name="category" class="rounded border border-outline-variant bg-white px-3 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-container">Cari berita</button>
            </form>
        </div>
    </div>
</section>
<section class="bg-background py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between gap-4"><p class="text-sm text-on-surface-variant">{{ $news->total() }} berita ditemukan</p>@if ($query || $category)<a href="{{ route('news.index') }}" class="text-sm font-bold text-primary hover:underline">Hapus filter</a>@endif</div>
        @if ($news->count())
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($news as $item)
                    <x-public.news-card :news="$item" />
                @endforeach
            </div>
            <div class="mt-8">{{ $news->links() }}</div>
        @else
            <div class="rounded-xl border border-outline-variant bg-surface px-6 py-16 text-center">
                <span class="text-4xl text-primary" aria-hidden="true">⌕</span>
                <h2 class="mt-4 font-display text-2xl font-bold">Berita tidak ditemukan</h2>
                <p class="mt-2 text-sm text-on-surface-variant">Coba kata kunci atau kategori lain.</p>
                <a href="{{ route('news.index') }}" class="mt-5 inline-flex rounded bg-primary px-5 py-3 text-sm font-bold text-white">Lihat semua berita</a>
            </div>
        @endif
    </div>
</section>
@endsection
