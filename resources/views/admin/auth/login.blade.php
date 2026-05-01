<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Giriş - Koğ Suit Otel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-background">
    <main class="flex min-h-screen items-center justify-center px-6">
        <form method="POST" action="{{ route('admin.login.store') }}" class="w-full max-w-md border border-outline-variant/30 bg-white p-8 shadow-soft">
            @csrf
            <h1 class="mb-2 font-display text-h1 text-primary">Admin Giriş</h1>
            <p class="mb-8 text-on-surface-variant">Rezervasyon ve oda yönetimi için giriş yapın.</p>
            <div class="space-y-6">
                <x-form-field name="email" label="E-posta" type="email" placeholder="admin@kogsuitotel.com" />
                <x-form-field name="password" label="Şifre" type="password" placeholder="••••••••" />
                <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" class="border-outline-variant text-primary focus:ring-primary">
                    Beni hatırla
                </label>
                <button class="w-full bg-primary px-6 py-3 text-on-primary hover:bg-primary-container">Giriş Yap</button>
            </div>
        </form>
    </main>
</body>
</html>
