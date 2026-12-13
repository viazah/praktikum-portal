@extends('layouts.public')

@section('title', 'Program Studi — Universitas Republik Indonesia')

@section('content')
<section class="bg-surface py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><span class="font-bold text-primary">Program Studi</span></nav>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Pendidikan Tinggi</p>
        <h1 class="mt-2 font-display text-4xl font-bold leading-tight sm:text-5xl">Fakultas & Program Studi</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-on-surface-variant">Pilihan bidang ilmu untuk mengembangkan potensi dan mempersiapkan kontribusi bagi masyarakat.</p>
    </div>
</section>
<section class="bg-background py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3"><div><span class="text-xs font-bold uppercase tracking-[0.16em] text-primary">{{ count($programs) }} Fakultas</span><h2 class="mt-1 font-display text-2xl font-bold">Pilihan akademik URI</h2></div><p class="text-sm text-on-surface-variant">Jenjang Sarjana, Magister, dan Doktor</p></div>
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($programs as $program)
                <article class="flex min-h-64 flex-col justify-between gap-5 rounded-xl border border-outline-variant bg-surface p-6 transition hover:border-primary">
                    <div><div class="flex items-center justify-between gap-3"><span class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-soft font-display text-2xl font-bold text-primary">{{ $program['icon'] }}</span><span class="rounded-full bg-success-container px-3 py-1 text-[11px] font-bold text-on-success-container">Akreditasi {{ $program['accreditation'] }}</span></div><h2 class="mt-5 font-display text-xl font-bold">{{ $program['faculty'] }}</h2><p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $program['description'] }}</p></div>
                    <div class="flex items-center justify-between border-t border-outline-variant pt-4 font-mono text-xs text-on-surface-variant"><span>Jenjang {{ $program['levels'] }}</span><span class="font-bold text-primary">{{ $program['count'] }}</span></div>
                </article>
            @endforeach
        </div>
    </div>
</section>
<section class="border-t border-outline-variant bg-surface py-12">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8"><div><h2 class="font-display text-2xl font-bold">Mulai perjalanan akademik Anda</h2><p class="mt-2 text-sm text-on-surface-variant">Kenali profil kampus dan fasilitas yang mendukung kegiatan belajar.</p></div><a href="{{ route('profile') }}" class="inline-flex items-center gap-2 self-start rounded bg-primary px-5 py-3 text-sm font-bold text-white hover:bg-primary-container">Tentang URI <span aria-hidden="true">→</span></a></div>
</section>
@endsection
