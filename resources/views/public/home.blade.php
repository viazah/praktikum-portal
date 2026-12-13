@extends('layouts.public')

@section('title', 'Beranda — Universitas Republik Indonesia')

@section('content')
@if ($slides->isNotEmpty())
<section x-data="{ slides: @js($slides), active: 0 }" aria-label="Sorotan utama kampus" class="relative isolate overflow-hidden bg-primary text-white">
    <div class="relative min-h-[540px] sm:min-h-[590px]">
        <template x-for="(slide, index) in slides" :key="slide.id">
            <div x-cloak x-show="active === index" x-transition:enter="transition-opacity duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="absolute inset-0 bg-cover bg-center" :style="slide.image ? { backgroundImage: 'linear-gradient(90deg, rgba(15,43,91,.95) 0%, rgba(15,43,91,.76) 56%, rgba(15,43,91,.35) 100%), url(' + slide.image + ')' } : {}">
                <div class="mx-auto flex min-h-[540px] max-w-7xl items-center px-4 py-16 sm:min-h-[590px] sm:px-6 lg:px-8">
                    <div class="max-w-3xl">
                        <h1 class="font-display text-4xl font-bold leading-[1.05] sm:text-5xl lg:text-6xl" x-text="slide.title"></h1>
                        <p class="mt-5 max-w-2xl whitespace-pre-line text-base leading-7 text-on-primary-container sm:text-lg" x-text="slide.subtitle"></p>
                        <template x-if="slide.button_label && slide.button_url">
                            <a :href="slide.button_url" class="mt-8 inline-flex items-center gap-3 rounded bg-accent px-6 py-3.5 text-sm font-bold text-primary transition hover:brightness-95"><span x-text="slide.button_label"></span><span aria-hidden="true">→</span></a>
                        </template>
                    </div>
                </div>
            </div>
        </template>
        @if ($slides->count() > 1)
            <div class="absolute bottom-7 right-4 z-10 flex items-center gap-3 sm:right-8">
                <button type="button" @click="active = (active + slides.length - 1) % slides.length" aria-label="Slide sebelumnya" class="flex h-10 w-10 items-center justify-center rounded border border-white/40 bg-primary/80 text-xl transition hover:bg-accent hover:text-primary">‹</button>
                <template x-for="(slide, index) in slides" :key="slide.id">
                    <button type="button" @click="active = index" :aria-label="'Tampilkan slide ' + (index + 1)" :aria-current="active === index" :class="active === index ? 'w-7 bg-accent' : 'w-3 bg-white/50'" class="h-2.5 rounded-full transition-all"></button>
                </template>
                <button type="button" @click="active = (active + 1) % slides.length" aria-label="Slide berikutnya" class="flex h-10 w-10 items-center justify-center rounded border border-white/40 bg-primary/80 text-xl transition hover:bg-accent hover:text-primary">›</button>
            </div>
        @endif
    </div>
</section>
@endif

@if ($welcome)
<section class="bg-surface py-16 sm:py-20">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:grid-cols-[.8fr_1.2fr] md:items-center lg:px-8">
        @if ($welcome->image_url)
            <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface-low">
                <img src="{{ $welcome->image_url }}" alt="{{ $welcome->title }}" loading="lazy" class="h-80 w-full object-cover object-top sm:h-[390px]">
            </div>
        @endif
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Sambutan Pimpinan</span>
            <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-on-surface sm:text-4xl">{{ $welcome->title }}</h2>
            <p class="mt-5 whitespace-pre-line text-base leading-7 text-on-surface-variant">{{ $welcome->content }}</p>
            <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center gap-2 rounded bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-container">Kenali visi & misi <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
@endif

@if ($news->isNotEmpty() || $announcements->isNotEmpty())
<section class="bg-background py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            @if ($news->isNotEmpty())
                <div class="lg:col-span-8">
                    <x-public.section-heading eyebrow="Kabar Kampus" title="Berita Terkini" link="{{ route('news.index') }}" link-label="Semua berita" />
                    <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($news as $item)
                            <x-public.news-card :news="$item" />
                        @endforeach
                    </div>
                </div>
            @endif
            @if ($announcements->isNotEmpty())
                <aside class="{{ $news->isNotEmpty() ? 'lg:col-span-4' : 'lg:col-span-12' }}">
                    <x-public.section-heading eyebrow="Informasi Resmi" title="Pengumuman" />
                    <div class="mt-7 divide-y divide-outline-variant overflow-hidden rounded-xl border border-outline-variant bg-surface">
                        @foreach ($announcements as $announcement)
                            <div class="block p-4">
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    @if ($announcement->category)<span class="rounded bg-primary-soft px-2.5 py-1 text-[11px] font-bold text-primary">{{ $announcement->category }}</span>@endif
                                    @if ($announcement->published_at)<time class="font-mono text-[11px] text-on-surface-variant">{{ $announcement->published_at->format('d M Y') }}</time>@endif
                                </div>
                                <h3 class="text-sm font-bold leading-5 text-on-surface">{{ $announcement->title }}</h3>
                                @if ($announcement->summary)<p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $announcement->summary }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                </aside>
            @endif
        </div>
    </div>
</section>
@endif

@if ($programs->isNotEmpty())
<section class="border-y border-outline-variant bg-surface py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Pendidikan Tinggi" title="Program Studi" link="{{ route('programs') }}" link-label="Lihat seluruh program" />
        <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($programs as $program)
                <article class="flex flex-col justify-between gap-5 rounded-xl border border-outline-variant bg-background p-6 transition hover:border-primary">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-primary-soft font-display text-2xl font-bold text-primary">{{ $program->icon ?: '•' }}</span>
                            @if ($program->accreditation)<span class="rounded-full bg-success-container px-3 py-1 text-[11px] font-bold text-on-success-container">Akreditasi {{ $program->accreditation }}</span>@endif
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-on-surface">{{ $program->name }}</h3>
                        @if ($program->description)<p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $program->description }}</p>@endif
                    </div>
                    @if ($program->degree)<div class="border-t border-outline-variant pt-4 font-mono text-xs text-on-surface-variant">Jenjang {{ $program->degree }}</div>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($facilities->isNotEmpty())
<section class="bg-background py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Infrastruktur Akademik" title="Fasilitas Kampus" link="{{ route('facilities') }}" link-label="Jelajahi fasilitas" />
        <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($facilities as $facility)
                <article class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
                    @if ($facility->image_url)<img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="h-52 w-full object-cover">@endif
                    <div class="p-5"><h3 class="font-display text-xl font-bold">{{ $facility->name }}</h3>@if ($facility->description)<p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $facility->description }}</p>@endif</div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($testimonials->isNotEmpty())
<section class="bg-primary-soft py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Suara Civitas & Alumni" title="Cerita dari Keluarga URI" />
        <div class="mt-7 grid gap-5 md:grid-cols-2">
            @foreach ($testimonials as $testimonial)
                <blockquote class="flex flex-col justify-between gap-6 rounded-xl border border-outline-variant bg-surface p-6 sm:p-8">
                    <p class="font-display text-xl leading-8 text-on-surface">“{{ $testimonial->quote }}”</p>
                    <footer class="flex items-center gap-3 border-t border-outline-variant pt-4">
                        @if ($testimonial->image_url)<img src="{{ $testimonial->image_url }}" alt="" class="h-11 w-11 rounded-full object-cover">@endif
                        <div><p class="font-bold text-on-surface">{{ $testimonial->name }}</p>@if ($testimonial->role)<p class="mt-1 text-sm text-on-surface-variant">{{ $testimonial->role }}</p>@endif</div>
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
