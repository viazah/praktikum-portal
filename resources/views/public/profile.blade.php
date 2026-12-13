@extends('layouts.public')

@section('title', 'Profil — Universitas Republik Indonesia')

@section('content')
<section class="bg-surface py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><span class="font-bold text-primary">Profil</span></nav>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Tentang Universitas</p>
        <h1 class="mt-2 max-w-3xl font-display text-4xl font-bold leading-tight sm:text-5xl">Mengenal Universitas Republik Indonesia</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-on-surface-variant">Bertumbuh bersama bangsa melalui pendidikan, penelitian, dan pengabdian yang berintegritas.</p>
    </div>
</section>
<section class="bg-background py-12 sm:py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
        <article class="rounded-xl border border-outline-variant bg-surface p-6 sm:p-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Arah Kami</span>
            <h2 class="mt-2 font-display text-3xl font-bold">Visi</h2>
            <div class="mt-5 border-l-4 border-accent bg-primary-soft p-5 text-base leading-7 text-primary">{{ $vision }}</div>
        </article>
        <article class="rounded-xl border border-outline-variant bg-surface p-6 sm:p-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Langkah Nyata</span>
            <h2 class="mt-2 font-display text-3xl font-bold">Misi</h2>
            <ol class="mt-5 space-y-4">
                @foreach ($missions as $mission)
                    <li class="flex gap-4 text-sm leading-6 text-on-surface-variant"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent-container text-xs font-bold text-primary">{{ $loop->iteration }}</span><span>{{ $mission }}</span></li>
                @endforeach
            </ol>
        </article>
    </div>
</section>
<section class="bg-primary text-white">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-[1fr_auto] md:items-center lg:px-8">
        <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-accent">Komitmen URI</p><h2 class="mt-2 font-display text-3xl font-bold">Ilmu yang tumbuh bersama masyarakat</h2><p class="mt-3 max-w-2xl text-sm leading-6 text-on-primary-container">Kami membangun lingkungan akademik yang terbuka, kolaboratif, dan bertanggung jawab untuk mendorong perubahan yang bermakna.</p></div>
        <a href="{{ route('programs') }}" class="inline-flex items-center justify-center gap-2 rounded bg-accent px-5 py-3 text-sm font-bold text-primary">Temukan program studi <span aria-hidden="true">→</span></a>
    </div>
</section>
@endsection
