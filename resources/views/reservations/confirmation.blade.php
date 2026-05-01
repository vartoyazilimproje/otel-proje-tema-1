<x-layouts.booking title="Rezervasyon Alındı - Koğ Suit Otel" step="Onay">
    <section class="section-frame grid gap-gutter py-16 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="border border-outline-variant/30 bg-white p-8 md:p-12">
                <span class="material-symbols-outlined mb-6 text-5xl text-secondary">task_alt</span>
                <h1 class="mb-4 font-display text-h1 text-on-surface">Ön rezervasyonunuz alındı</h1>
                <p class="mb-8 max-w-2xl text-body-lg text-on-surface-variant">Referans kodunuz <strong class="text-secondary">{{ $reservation->reference_code }}</strong>. IBAN ödemeniz manuel olarak kontrol edildikten sonra rezervasyon durumunuz güncellenecektir.</p>
                <div class="grid gap-4 border-y border-outline-variant/30 py-6 text-body-md md:grid-cols-2">
                    <div><span class="label-caps mb-2 block text-on-surface-variant">Misafir</span>{{ $reservation->guestName() }}</div>
                    <div><span class="label-caps mb-2 block text-on-surface-variant">Durum</span>{{ str_replace('_', ' ', $reservation->status) }}</div>
                    <div><span class="label-caps mb-2 block text-on-surface-variant">Telefon</span>{{ $reservation->phone }}</div>
                    <div><span class="label-caps mb-2 block text-on-surface-variant">E-posta</span>{{ $reservation->email }}</div>
                </div>
                <a href="{{ route('home') }}" class="mt-8 inline-flex bg-primary px-6 py-3 text-on-primary hover:bg-primary-container">Ana Sayfaya Dön</a>
            </div>
        </div>
        <div class="lg:col-span-4">
            <x-booking-summary :reservation="$reservation" />
        </div>
    </section>
</x-layouts.booking>
