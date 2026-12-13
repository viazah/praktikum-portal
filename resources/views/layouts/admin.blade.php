<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2b5b">
    <title>@yield('title', 'Admin') — Portal URI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-surface antialiased">
    <div class="min-h-screen md:flex">
        <aside class="flex w-full flex-col bg-primary text-white md:min-h-screen md:w-64">
            <a href="{{ route('admin.dashboard') }}" class="border-b border-white/15 px-6 py-5 font-display text-xl font-bold">Portal Admin URI</a>
            <nav aria-label="Menu admin" class="flex max-h-[calc(100vh-9rem)] flex-col gap-1 overflow-y-auto p-4">
                <a href="{{ route('admin.dashboard') }}" class="rounded px-4 py-3 hover:bg-white/10">Dashboard</a>
                <a href="{{ route('admin.posts.index', ['type' => 'news']) }}" class="rounded px-4 py-3 hover:bg-white/10">Berita</a>
                <a href="{{ route('admin.posts.index', ['type' => 'announcement']) }}" class="rounded px-4 py-3 hover:bg-white/10">Pengumuman</a>
                @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                    <a href="{{ route('admin.hero-slides.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Hero Slider</a>
                    <a href="{{ route('admin.pages.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Sambutan & Visi-Misi</a>
                    <a href="{{ route('admin.study-programs.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Program Studi</a>
                    <a href="{{ route('admin.facilities.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Fasilitas</a>
                    <a href="{{ route('admin.testimonials.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Testimoni</a>
                    <a href="{{ route('admin.site-links.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Tautan Situs</a>
                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}" class="rounded px-4 py-3 hover:bg-white/10">Pengguna</a>
                    @endcan
                @endif
                <a href="{{ route('home') }}" class="rounded px-4 py-3 hover:bg-white/10">Lihat portal publik</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto p-4">
                @csrf
                <button type="submit" class="w-full rounded border border-white/30 px-4 py-3 text-left hover:bg-white/10">Keluar</button>
            </form>
        </aside>
        <main class="min-w-0 flex-1 p-6 md:p-10">
            @yield('content')
        </main>
    </div>
</body>
</html>
