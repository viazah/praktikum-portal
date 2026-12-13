@extends('layouts.public')

@section('title', 'Beranda — Universitas Republik Indonesia')

@section('content')
<section x-data="{ slides: @js($slides), active: 0 }" aria-label="Sorotan utama kampus" class="relative isolate overflow-hidden bg-primary text-white">
    <div class="relative min-h-[540px] sm:min-h-[590px]">
        <template x-for="(slide, index) in slides" :key="slide.title">
            <div x-cloak x-show="active === index" x-transition:enter="transition-opacity duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="absolute inset-0 bg-cover bg-center" :style="{ backgroundImage: 'linear-gradient(90deg, rgba(15,43,91,.95) 0%, rgba(15,43,91,.76) 56%, rgba(15,43,91,.35) 100%), url(' + slide.image + ')' }">
                <div class="mx-auto flex min-h-[540px] max-w-7xl items-center px-4 py-16 sm:min-h-[590px] sm:px-6 lg:px-8">
                    <div class="max-w-3xl">
                        <span class="inline-flex rounded-full bg-accent px-4 py-2 text-xs font-bold uppercase tracking-wider text-primary" x-text="slide.eyebrow"></span>
                        <h1 class="mt-6 font-display text-4xl font-bold leading-[1.05] sm:text-5xl lg:text-6xl" x-text="slide.title"></h1>
                        <p class="mt-5 max-w-2xl text-base leading-7 text-on-primary-container sm:text-lg" x-text="slide.description"></p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('programs') }}" class="inline-flex items-center gap-3 rounded bg-accent px-6 py-3.5 text-sm font-bold text-primary transition hover:brightness-95">Jelajahi Program Studi <span aria-hidden="true">→</span></a>
                            <a href="{{ route('profile') }}" class="inline-flex items-center rounded border border-white/50 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Tentang URI</a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <div class="absolute bottom-7 right-4 z-10 flex items-center gap-3 sm:right-8">
            <button type="button" @click="active = (active + slides.length - 1) % slides.length" aria-label="Slide sebelumnya" class="flex h-10 w-10 items-center justify-center rounded border border-white/40 bg-primary/80 text-xl transition hover:bg-accent hover:text-primary">‹</button>
            <template x-for="(slide, index) in slides" :key="index">
                <button type="button" @click="active = index" :aria-label="'Tampilkan slide ' + (index + 1)" :aria-current="active === index" :class="active === index ? 'w-7 bg-accent' : 'w-3 bg-white/50'" class="h-2.5 rounded-full transition-all"></button>
            </template>
            <button type="button" @click="active = (active + 1) % slides.length" aria-label="Slide berikutnya" class="flex h-10 w-10 items-center justify-center rounded border border-white/40 bg-primary/80 text-xl transition hover:bg-accent hover:text-primary">›</button>
        </div>
    </div>
    <div class="border-t border-white/10 bg-primary-container">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-5 px-4 py-6 sm:px-6 md:grid-cols-4 lg:px-8">
            @foreach ([['42', 'Program Studi'], ['28.450', 'Mahasiswa Aktif'], ['1.120', 'Dosen & Peneliti'], ['Unggul', 'Akreditasi Institusi']] as [$value, $label])
                <div class="flex items-center gap-3 border-white/15 md:border-r md:pl-5 first:md:pl-0 last:md:border-0">
                    <span class="font-display text-2xl font-bold text-accent sm:text-3xl">{{ $value }}</span>
                    <span class="text-xs leading-5 text-on-primary-container sm:text-sm">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-surface py-16 sm:py-20">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:grid-cols-[.8fr_1.2fr] md:items-center lg:px-8">
        <div class="overflow-hidden rounded-xl border border-outline-variant bg-surface-low">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=1000&q=85" alt="Rektor Universitas Republik Indonesia" loading="lazy" class="h-80 w-full object-cover object-top sm:h-[390px]">
            <div class="border-t-2 border-accent bg-primary px-6 py-4 text-white">
                <p class="font-bold">Prof. Dr. Ir. Agung Pratama, M.Sc.</p>
                <p class="mt-1 text-sm text-on-primary-container">Rektor Universitas Republik Indonesia</p>
            </div>
        </div>
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Sambutan Pimpinan</span>
            <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-on-surface sm:text-4xl">Dedikasi Keilmuan untuk Kemajuan Peradaban dan Bangsa</h2>
            <p class="mt-5 text-base leading-7 text-on-surface-variant">Selamat datang di portal resmi Universitas Republik Indonesia. Kami berkomitmen menyelenggarakan pendidikan tinggi bermutu, riset berdampak nyata, serta pengabdian kepada masyarakat yang berlandaskan integritas akademik.</p>
            <p class="mt-4 text-sm leading-6 text-on-surface-variant">Melalui kolaborasi lintas disiplin, kami mempersiapkan lulusan yang adaptif, berkarakter, dan siap menjawab tantangan global.</p>
            <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center gap-2 rounded bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-container">Kenali visi & misi <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>

<section class="bg-background py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <x-public.section-heading eyebrow="Kabar Kampus" title="Berita Terkini" link="{{ route('news.index') }}" link-label="Semua berita" />
                <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($news as $item)
                        <x-public.news-card :news="$item" />
                    @endforeach
                </div>
            </div>
            <aside class="lg:col-span-4">
                <x-public.section-heading eyebrow="Informasi Resmi" title="Pengumuman" />
                <div class="mt-7 divide-y divide-outline-variant overflow-hidden rounded-xl border border-outline-variant bg-surface">
                    @foreach ($announcements as $announcement)
                        <a href="{{ route('news.index') }}" class="block p-4 transition hover:bg-surface-low">
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <span class="rounded bg-primary-soft px-2.5 py-1 text-[11px] font-bold text-primary">{{ $announcement['category'] }}</span>
                                <time class="font-mono text-[11px] text-on-surface-variant">{{ $announcement['date'] }}</time>
                            </div>
                            <h3 class="text-sm font-bold leading-5 text-on-surface">{{ $announcement['title'] }}</h3>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="border-y border-outline-variant bg-surface py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Pendidikan Tinggi" title="Fakultas & Program Studi Unggulan" description="Kurikulum berbasis riset dan kebutuhan masyarakat pada jenjang Sarjana, Magister, dan Doktor." link="{{ route('programs') }}" link-label="Lihat seluruh program" />
        <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($programs as $program)
                <article class="flex flex-col justify-between gap-5 rounded-xl border border-outline-variant bg-background p-6 transition hover:border-primary">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-primary-soft font-display text-2xl font-bold text-primary">{{ $program['icon'] }}</span>
                            <span class="rounded-full bg-success-container px-3 py-1 text-[11px] font-bold text-on-success-container">Akreditasi {{ $program['accreditation'] }}</span>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-on-surface">{{ $program['faculty'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $program['description'] }}</p>
                    </div>
                    <div class="flex justify-between border-t border-outline-variant pt-4 font-mono text-xs text-on-surface-variant"><span>{{ $program['levels'] }}</span><span class="font-bold text-primary">{{ $program['count'] }}</span></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-background py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Infrastruktur Akademik" title="Fasilitas Kampus Terpadu" description="Sarana modern yang mendukung pembelajaran, riset, dan kehidupan kampus." link="{{ route('facilities') }}" link-label="Jelajahi fasilitas" />
        <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($facilities as $facility)
                <article class="overflow-hidden rounded-xl border border-outline-variant bg-surface">
                    <img src="{{ $facility['image'] }}" alt="{{ $facility['alt'] }}" loading="lazy" class="h-52 w-full object-cover">
                    <div class="p-5"><h3 class="font-display text-xl font-bold">{{ $facility['name'] }}</h3><p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $facility['description'] }}</p></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-primary-soft py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-public.section-heading eyebrow="Suara Civitas & Alumni" title="Cerita dari Keluarga URI" />
        <div class="mt-7 grid gap-5 md:grid-cols-2">
            @foreach ($testimonials as $testimonial)
                <blockquote class="flex flex-col justify-between gap-6 rounded-xl border border-outline-variant bg-surface p-6 sm:p-8">
                    <p class="font-display text-xl leading-8 text-on-surface">“{{ $testimonial['quote'] }}”</p>
                    <footer class="border-t border-outline-variant pt-4"><p class="font-bold text-on-surface">{{ $testimonial['name'] }}</p><p class="mt-1 text-sm text-on-surface-variant">{{ $testimonial['role'] }}</p></footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endsection
