@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <header class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wide text-primary">Portal Admin</p>
        <h1 class="mt-2 font-display text-3xl font-bold">Dashboard</h1>
        <p class="mt-2 text-on-surface-variant">Halo, {{ auth()->user()->name }}. Anda masuk sebagai {{ auth()->user()->role }}.</p>
    </header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <a href="{{ route('admin.posts.index', ['type' => 'news']) }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary">
            <h2 class="font-display text-xl font-bold">Berita</h2><p class="mt-2 text-sm text-on-surface-variant">Kelola berita dan artikel kampus.</p>
        </a>
        <a href="{{ route('admin.posts.index', ['type' => 'announcement']) }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary">
            <h2 class="font-display text-xl font-bold">Pengumuman</h2><p class="mt-2 text-sm text-on-surface-variant">Kelola informasi resmi untuk pengunjung.</p>
        </a>
        @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
            <a href="{{ route('admin.hero-slides.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Hero Slider</h2><p class="mt-2 text-sm text-on-surface-variant">Atur sorotan utama beranda.</p></a>
            <a href="{{ route('admin.pages.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Sambutan & Visi-Misi</h2><p class="mt-2 text-sm text-on-surface-variant">Kelola konten halaman institusi.</p></a>
            <a href="{{ route('admin.study-programs.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Program Studi</h2><p class="mt-2 text-sm text-on-surface-variant">Atur jenjang dan akreditasi.</p></a>
            <a href="{{ route('admin.facilities.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Fasilitas</h2><p class="mt-2 text-sm text-on-surface-variant">Kelola informasi fasilitas kampus.</p></a>
            <a href="{{ route('admin.testimonials.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Testimoni</h2><p class="mt-2 text-sm text-on-surface-variant">Kelola suara civitas dan alumni.</p></a>
            <a href="{{ route('admin.site-links.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Tautan Situs</h2><p class="mt-2 text-sm text-on-surface-variant">Atur tautan pada footer.</p></a>
            <a href="{{ route('admin.users.index') }}" class="rounded-md border border-outline-variant bg-surface p-6 transition hover:border-primary"><h2 class="font-display text-xl font-bold">Pengguna</h2><p class="mt-2 text-sm text-on-surface-variant">Kelola akun admin dan editor.</p></a>
        @endif
    </section>
@endsection
