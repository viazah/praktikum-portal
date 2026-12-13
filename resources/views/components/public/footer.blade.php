<footer id="sistem-informasi" class="border-t-4 border-accent bg-primary text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
        <div class="flex flex-col gap-4 lg:col-span-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded bg-accent font-display text-lg font-bold text-primary">URI</span>
                <span class="font-display text-lg font-bold leading-tight">UNIVERSITAS REPUBLIK INDONESIA</span>
            </a>
            <p class="max-w-sm text-sm leading-6 text-on-primary-container">Jl. Merdeka Raya No. 17, Kampus Terpadu Nusantara, Jakarta Selatan 12950, Indonesia.</p>
            <p class="font-mono text-xs text-accent">NPSN: 001099 · Akreditasi: Unggul</p>
        </div>
        <div class="lg:col-span-3">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-accent">Sistem Informasi</h2>
            <ul class="space-y-2 text-sm text-on-primary-container">
                <li><a class="hover:text-white" href="#sistem-informasi">SIAKAD</a></li>
                <li><a class="hover:text-white" href="#sistem-informasi">E-Learning & LMS URI</a></li>
                <li><a class="hover:text-white" href="#sistem-informasi">Perpustakaan Digital</a></li>
                <li><a class="hover:text-white" href="#sistem-informasi">Repository Riset & Jurnal</a></li>
            </ul>
        </div>
        <div class="lg:col-span-2">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-accent">Jelajahi</h2>
            <ul class="space-y-2 text-sm text-on-primary-container">
                <li><a class="hover:text-white" href="{{ route('profile') }}">Profil</a></li>
                <li><a class="hover:text-white" href="{{ route('programs') }}">Program Studi</a></li>
                <li><a class="hover:text-white" href="{{ route('facilities') }}">Fasilitas</a></li>
                <li><a class="hover:text-white" href="{{ route('news.index') }}">Berita Kampus</a></li>
            </ul>
        </div>
        <div class="lg:col-span-3">
            <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-accent">Kontak Resmi</h2>
            <ul class="space-y-2 text-sm text-on-primary-container">
                <li>(021) 5082-1945</li>
                <li><a class="hover:text-white" href="mailto:humas@uri.ac.id">humas@uri.ac.id</a></li>
                <li>Senin–Jumat, 08.00–16.00 WIB</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 bg-primary-container">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 text-xs text-on-primary-container sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <span>© 2026 Universitas Republik Indonesia. Seluruh hak cipta dilindungi.</span>
            <span>Portal Resmi Pendidikan Tinggi Nasional</span>
        </div>
    </div>
</footer>
