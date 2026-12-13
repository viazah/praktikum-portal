<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2b5b">
    <title>Login Admin — Portal URI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-background font-body text-on-surface">
    <header class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-6">
        <a href="{{ route('home') }}" class="font-semibold text-primary hover:underline">← Kembali ke portal publik URI</a>
        <span class="font-mono text-sm text-on-surface-variant">Akses Admin</span>
    </header>
    <main class="flex flex-1 items-center justify-center px-6 py-10">
        <section class="w-full max-w-md overflow-hidden rounded-md border border-outline-variant bg-surface">
            <div class="border-b-4 border-accent bg-primary px-8 py-7 text-center text-white">
                <p class="font-display text-2xl font-bold">Portal Administrasi URI</p>
                <p class="mt-1 text-sm text-on-primary-container">Masuk untuk mengelola konten institusi</p>
            </div>
            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5 p-8">
                @csrf
                <div>
                    <label for="email" class="mb-1 block text-sm font-bold">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="w-full rounded border border-outline-variant px-3 py-2.5 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    @error('email')
                        <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-bold">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded border border-outline-variant px-3 py-2.5 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    @error('password')
                        <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-primary focus:ring-primary">
                    Ingat sesi saya
                </label>
                <button type="submit" class="w-full rounded bg-primary px-4 py-3 font-bold text-white hover:bg-primary-container">Masuk</button>
                <p class="text-center text-xs text-on-surface-variant">Akses hanya untuk akun administrator dan editor yang terdaftar.</p>
            </form>
        </section>
    </main>
    <footer class="px-6 py-5 text-center text-sm text-on-surface-variant">© {{ now()->year }} Universitas Republik Indonesia</footer>
</body>
</html>
