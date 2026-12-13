@extends('layouts.public')

@section('title', $article['title'].' — Universitas Republik Indonesia')

@section('content')
<section class="border-b border-outline-variant bg-surface py-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><nav aria-label="Breadcrumb" class="text-xs text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a><span class="mx-2">/</span><span class="font-bold text-primary">Artikel</span></nav></div>
</section>
<section class="bg-background py-8 sm:py-12">
    <div class="mx-auto grid max-w-7xl items-start gap-6 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
        <article class="overflow-hidden rounded-xl border border-outline-variant bg-surface lg:col-span-8">
            <img src="{{ $article['image'] }}" alt="{{ $article['alt'] }}" class="h-64 w-full object-cover sm:h-[390px]">
            <div class="p-5 sm:p-8 lg:p-10">
                <header class="border-b border-outline-variant pb-6">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-on-surface-variant">
                        <span class="rounded-full bg-primary-soft px-3 py-1 font-bold text-primary">{{ $article['category'] }}</span>
                        <time>{{ $article['date'] }}</time><span aria-hidden="true">·</span><span>Oleh {{ $article['author'] }}</span>
                    </div>
                    <h1 class="mt-5 font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $article['title'] }}</h1>
                    <p class="mt-4 text-base leading-7 text-on-surface-variant">{{ $article['excerpt'] }}</p>
                </header>
                <div class="prose-copy mt-7 max-w-none text-base leading-8 text-on-surface-variant">
                    @foreach ($article['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                    <blockquote class="my-7 rounded-r-lg border-l-4 border-accent bg-primary-soft p-5 font-display text-xl leading-8 text-primary">“Gelar akademik adalah amanah keilmuan untuk menghadirkan solusi nyata bagi masyarakat dan kemajuan bangsa.”</blockquote>
                </div>
                <footer class="mt-8 flex flex-col gap-4 border-t border-outline-variant pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-sm font-bold text-on-surface-variant">Bagikan kabar kampus</span>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary hover:underline"><span aria-hidden="true">←</span> Kembali ke semua berita</a>
                </footer>
            </div>
        </article>
        <aside class="space-y-6 lg:col-span-4">
            <section class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
                <div class="flex items-center justify-between border-b-2 border-accent bg-primary px-5 py-4 text-white"><h2 class="font-bold">Berita Terkini</h2><span class="font-mono text-xs text-accent">{{ count($latestNews) }} artikel</span></div>
                <div class="divide-y divide-outline-variant">
                    @foreach ($latestNews as $item)
                        <a href="{{ route('news.show', $item['slug']) }}" class="flex gap-3 p-4 transition hover:bg-surface-low">
                            <img src="{{ $item['image'] }}" alt="" loading="lazy" class="h-16 w-20 shrink-0 rounded object-cover">
                            <span class="min-w-0"><span class="block text-[11px] font-bold uppercase text-primary">{{ $item['category'] }} · {{ $item['short_date'] }}</span><span class="mt-1 line-clamp-2 block text-sm font-bold leading-5 text-on-surface">{{ $item['title'] }}</span></span>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('news.index') }}" class="block border-t border-outline-variant px-5 py-3 text-center text-sm font-bold text-primary hover:bg-surface-low">Lihat semua berita →</a>
            </section>
            <section class="rounded-xl border border-outline-variant bg-surface p-5">
                <h2 class="font-bold text-primary">Kontak Redaksi & Humas</h2>
                <p class="mt-2 text-sm leading-6 text-on-surface-variant">Kirimkan rilis kegiatan fakultas atau prestasi mahasiswa melalui surat elektronik resmi redaksi.</p>
                <a href="mailto:redaksi@uri.ac.id" class="mt-3 inline-block font-mono text-sm text-on-surface hover:underline">redaksi@uri.ac.id</a>
            </section>
        </aside>
    </div>
</section>
@endsection
