<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2b5b">
    <meta name="description" content="Portal resmi Universitas Republik Indonesia. Informasi profil, program studi, fasilitas, dan kabar kampus.">
    <title>@yield('title', 'Universitas Republik Indonesia')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-surface antialiased">
    <div class="flex min-h-screen flex-col">
        <x-public.navbar />
        <main class="flex-1">
            @yield('content')
        </main>
        <x-public.footer />
    </div>
</body>
</html>
