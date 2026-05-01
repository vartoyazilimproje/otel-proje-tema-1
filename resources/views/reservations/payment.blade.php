<x-layouts.booking title="Ödeme - Koğ Suit Otel" step="Rezervasyon">
    <section class="section-frame grid gap-gutter py-16 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <h1 class="mb-4 font-display text-h1 text-on-surface">Ödeme Bölümü</h1>
            <p class="mb-8 text-body-md text-on-surface-variant">Rezervasyonunuz kaydedildi. Lütfen toplam tutarı aşağıdaki IBAN'a transfer edin ve açıklama kısmına referans kodunu yazın.</p>

            <section class="border border-outline-variant/30 bg-surface-container p-8">
                <h2 class="mb-2 font-display text-h3">IBAN ile Ödeme</h2>
                <p class="mb-8 text-body-md text-on-surface-variant">Ödemeniz hesabımıza geçtikten sonra rezervasyon onayınız e-posta veya telefon üzerinden bildirilecektir.</p>
                <div class="space-y-4 border border-outline-variant/40 bg-white p-6">
                    <div class="flex flex-col gap-2 border-b border-outline-variant/30 pb-4 md:flex-row md:justify-between">
                        <span class="label-caps text-on-surface-variant">Banka</span>
                        <span>{{ env('HOTEL_BANK_NAME', 'Ziraat Bankası') }}</span>
                    </div>
                    <div class="flex flex-col gap-2 border-b border-outline-variant/30 pb-4 md:flex-row md:justify-between">
                        <span class="label-caps text-on-surface-variant">Alıcı Adı</span>
                        <span>{{ env('HOTEL_BANK_ACCOUNT_OWNER') }}</span>
                    </div>
                    <div class="flex flex-col gap-2 border-b border-outline-variant/30 pb-4 md:flex-row md:items-center md:justify-between">
                        <span class="label-caps text-on-surface-variant">IBAN</span>
                        <button type="button" data-copy="{{ env('HOTEL_BANK_IBAN') }}" class="inline-flex items-center gap-2 text-left font-medium tracking-wide text-on-surface hover:text-secondary">
                            {{ env('HOTEL_BANK_IBAN') }}
                            <span class="material-symbols-outlined text-[20px]">content_copy</span>
                        </button>
                    </div>
                    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                        <span class="label-caps text-secondary">Referans Kodu</span>
                        <button type="button" data-copy="{{ $reservation->reference_code }}" class="inline-flex items-center gap-2 text-left text-body-lg font-bold tracking-[0.18em] text-secondary hover:text-primary">
                            {{ $reservation->reference_code }}
                            <span class="material-symbols-outlined text-[20px]">content_copy</span>
                        </button>
                    </div>
                </div>
                <div class="mt-8 border-l-2 border-secondary bg-tertiary/5 p-4 text-body-sm text-on-surface-variant">
                    Açıklama kısmına referans kodunu yazmanız, ödemenizin daha hızlı eşleşmesini sağlar.
                </div>
            </section>
        </div>

        <div class="lg:col-span-4">
            <x-booking-summary :reservation="$reservation">
                <a href="{{ route('reservations.confirmation', $reservation->reference_code) }}" class="mt-3 flex w-full items-center justify-center gap-2 bg-secondary px-6 py-4 text-on-secondary transition hover:bg-on-secondary-container">
                    Onay Bilgisine Git
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </x-booking-summary>
        </div>
    </section>
</x-layouts.booking>
