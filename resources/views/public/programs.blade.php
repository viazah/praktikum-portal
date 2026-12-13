@extends('layouts.public')

@section('title', 'Program Studi — Universitas Republik Indonesia')

@section('content')
<section class="bg-surface py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><span class="font-bold text-primary">Program Studi</span></nav>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Pendidikan Tinggi</p>
        <h1 class="mt-2 font-display text-4xl font-bold leading-tight sm:text-5xl">Program Studi</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-on-surface-variant">{{ $programs->total() }} program studi tersedia.</p>
    </div>
</section>
<section class="bg-background py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($programs->count())
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="flex min-h-56 flex-col justify-between gap-5 rounded-xl border border-outline-variant bg-surface p-6 transition hover:border-primary">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-soft font-display text-2xl font-bold text-primary">{{ $program->icon ?: '•' }}</span>
                                @if ($program->accreditation)<span class="rounded-full bg-success-container px-3 py-1 text-[11px] font-bold text-on-success-container">Akreditasi {{ $program->accreditation }}</span>@endif
                            </div>
                            <h2 class="mt-5 font-display text-xl font-bold">{{ $program->name }}</h2>
                            @if ($program->description)<p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $program->description }}</p>@endif
                        </div>
                        @if ($program->degree)<div class="border-t border-outline-variant pt-4 font-mono text-xs text-on-surface-variant">Jenjang {{ $program->degree }}</div>@endif
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $programs->links() }}</div>
        @else
            <div class="rounded-xl border border-outline-variant bg-surface px-6 py-14 text-center text-sm text-on-surface-variant">Informasi program studi belum tersedia.</div>
        @endif
    </div>
</section>
@endsection
