@extends('layouts.public')

@section('title', 'Fasilitas — Universitas Republik Indonesia')

@section('content')
<section class="bg-surface py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><span class="font-bold text-primary">Fasilitas</span></nav>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Infrastruktur Akademik</p>
        <h1 class="mt-2 font-display text-4xl font-bold leading-tight sm:text-5xl">Fasilitas Kampus</h1>
    </div>
</section>
<section class="bg-background py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($facilities->count())
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="overflow-hidden rounded-xl border border-outline-variant bg-surface transition-colors hover:border-primary">
                        @if ($facility->image_url)<img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="h-56 w-full object-cover">@endif
                        <div class="p-6"><span class="text-xs font-bold uppercase tracking-wider text-primary">Fasilitas URI</span><h2 class="mt-2 font-display text-2xl font-bold">{{ $facility->name }}</h2>@if ($facility->description)<p class="mt-3 text-sm leading-6 text-on-surface-variant">{{ $facility->description }}</p>@endif</div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $facilities->links() }}</div>
        @else
            <div class="rounded-xl border border-outline-variant bg-surface px-6 py-14 text-center text-sm text-on-surface-variant">Informasi fasilitas belum tersedia.</div>
        @endif
    </div>
</section>
@endsection
