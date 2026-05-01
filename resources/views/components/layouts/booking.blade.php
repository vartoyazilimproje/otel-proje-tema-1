<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Rezervasyon - Koğ Suit Otel' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-background antialiased">
    <header class="sticky top-0 z-50 border-b border-outline-variant/30 bg-white">
        <div class="mx-auto flex max-w-screen-2xl items-center justify-between px-6 py-5 md:px-12">
            <a href="{{ route('home') }}" class="font-body text-lg font-black uppercase tracking-[0.22em] text-primary">Koğ Suit Otel</a>
            <span class="label-caps hidden text-primary md:block">{{ $step ?? 'Rezervasyon' }}</span>
            <a href="{{ route('home') }}" class="label-caps text-outline hover:text-primary">Siteye Dön</a>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <x-public-footer />
</body>
</html>
