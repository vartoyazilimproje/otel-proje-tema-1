@props(['active' => null])

<footer class="mt-32 border-t border-outline-variant/30 bg-white">
    <div class="section-frame grid gap-12 py-20 md:grid-cols-3">
        <div>
            <div class="mb-5 font-display text-xl font-semibold text-primary">Koğ Suit Otel</div>
            <p class="max-w-sm text-sm leading-relaxed text-on-surface-variant">© 2026 Koğ Suit Otel. Varto, Muş. Doğal zarafetle tasarlandı.</p>
            <a href="https://wa.me/905551234567" class="mt-6 inline-flex items-center gap-2 rounded-full border border-green-500/20 bg-green-500/10 px-4 py-2 text-sm text-green-700 transition hover:bg-green-500/20">
                <span class="material-symbols-outlined text-[18px]">forum</span>
                WhatsApp Destek
            </a>
        </div>
        <nav class="flex flex-col gap-3 text-sm">
            <a class="hover:text-primary {{ $active === 'rooms' ? 'text-primary underline underline-offset-4' : 'text-on-surface-variant' }}" href="{{ route('rooms.index') }}">Odalar</a>
            <a class="text-on-surface-variant hover:text-primary" href="{{ route('home') }}#olanaklar">Olanaklar</a>
            <a class="hover:text-primary {{ $active === 'about' ? 'text-primary underline underline-offset-4' : 'text-on-surface-variant' }}" href="{{ route('pages.about-contact') }}">Hakkımızda</a>
        </nav>
        <nav class="flex flex-col gap-3 text-sm">
            <a class="text-on-surface-variant hover:text-primary" href="{{ route('pages.about-contact') }}#iletisim">İletişim</a>
            <a class="text-on-surface-variant hover:text-primary" href="{{ route('pages.about-contact') }}#konum">Konum</a>
            <a class="text-on-surface-variant hover:text-primary" href="#">Gizlilik Politikası</a>
        </nav>
    </div>
</footer>
