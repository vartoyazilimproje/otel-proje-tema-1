@props(['active' => null])

@php
    $links = [
        'rooms' => ['label' => 'Odalar', 'href' => route('rooms.index')],
        'amenities' => ['label' => 'Olanaklar', 'href' => route('home').'#olanaklar'],
        'about' => ['label' => 'Hakkımızda', 'href' => route('pages.about-contact')],
        'contact' => ['label' => 'İletişim', 'href' => route('pages.about-contact').'#iletisim'],
    ];
@endphp

<header class="fixed top-0 z-50 w-full border-b border-outline-variant/30 bg-white/95 shadow-sm backdrop-blur-sm">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 md:px-8">
        <a href="{{ route('home') }}" class="font-display text-xl font-bold tracking-tight text-primary md:text-2xl">Koğ Suit Otel</a>
        <nav class="hidden items-center gap-8 md:flex">
            @foreach ($links as $key => $link)
                <a href="{{ $link['href'] }}" class="font-display text-sm tracking-tight transition-colors {{ $active === $key ? 'border-b-2 border-primary pb-1 text-primary' : 'text-on-surface-variant hover:text-primary' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
        <a href="{{ route('rooms.index') }}" class="rounded-soft bg-primary px-5 py-2 text-sm font-medium text-on-primary transition hover:bg-primary-container">
            Rezervasyon Yap
        </a>
    </div>
</header>
