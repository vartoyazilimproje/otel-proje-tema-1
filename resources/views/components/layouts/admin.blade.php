<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin - Koğ Suit Otel' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-container-low text-on-background antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-72 border-r border-outline-variant/40 bg-white p-8 lg:block">
            <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl font-semibold text-primary">Koğ Suit</a>
            <nav class="mt-10 flex flex-col gap-3 text-sm">
                <a class="px-3 py-2 hover:bg-surface-container" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="px-3 py-2 hover:bg-surface-container" href="{{ route('admin.room-types.index') }}">Oda Tipleri</a>
                <a class="px-3 py-2 hover:bg-surface-container" href="{{ route('admin.room-numbers.index') }}">Oda Numaraları</a>
                <a class="px-3 py-2 hover:bg-surface-container" href="{{ route('admin.reservations.index') }}">Rezervasyonlar</a>
                <form method="POST" action="{{ route('admin.logout') }}" class="pt-6">
                    @csrf
                    <button class="label-caps text-outline hover:text-primary">Çıkış Yap</button>
                </form>
            </nav>
        </aside>
        <div class="flex-1">
            <header class="flex items-center justify-between border-b border-outline-variant/40 bg-white px-6 py-4 lg:px-10">
                <span class="label-caps text-outline">Admin Panel</span>
                <a href="{{ route('home') }}" class="text-sm text-on-surface-variant hover:text-primary">Siteye git</a>
            </header>
            <main class="p-6 lg:p-10">
                @if (session('status'))
                    <div class="mb-6 border border-secondary-container bg-secondary-container/60 px-4 py-3 text-sm text-on-secondary-container">
                        {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
