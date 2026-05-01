<x-layouts.admin title="{{ $reservation->reference_code }} - Rezervasyon">
    <div class="mb-8 flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <h1 class="font-display text-h1 text-primary">{{ $reservation->reference_code }}</h1>
            <p class="text-on-surface-variant">{{ $reservation->guestName() }} rezervasyonu.</p>
        </div>
        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" class="flex gap-3">
            @csrf @method('PATCH')
            <select name="status" class="border border-outline-variant bg-white p-3">
                <option value="pending_payment" @selected($reservation->status === 'pending_payment')>Ödeme Bekliyor</option>
                <option value="confirmed" @selected($reservation->status === 'confirmed')>Onaylı</option>
                <option value="cancelled" @selected($reservation->status === 'cancelled')>İptal</option>
            </select>
            <button class="bg-primary px-5 py-3 text-on-primary">Durumu Güncelle</button>
        </form>
    </div>
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="border border-outline-variant/30 bg-white p-6 lg:col-span-2">
            <h2 class="mb-6 font-display text-h3">Misafir Bilgileri</h2>
            <dl class="grid gap-5 md:grid-cols-2">
                <div><dt class="label-caps text-on-surface-variant">Ad Soyad</dt><dd>{{ $reservation->guestName() }}</dd></div>
                <div><dt class="label-caps text-on-surface-variant">TC Kimlik</dt><dd>{{ $reservation->tc_identity }}</dd></div>
                <div><dt class="label-caps text-on-surface-variant">Telefon</dt><dd>{{ $reservation->phone }}</dd></div>
                <div><dt class="label-caps text-on-surface-variant">E-posta</dt><dd>{{ $reservation->email }}</dd></div>
                <div><dt class="label-caps text-on-surface-variant">Not</dt><dd>{{ $reservation->notes ?: '-' }}</dd></div>
            </dl>
        </section>
        <section class="border border-outline-variant/30 bg-white p-6">
            <h2 class="mb-6 font-display text-h3">Konaklama</h2>
            <div class="space-y-4">
                <p><span class="label-caps block text-on-surface-variant">Oda</span>{{ $reservation->roomType?->name }}</p>
                <p><span class="label-caps block text-on-surface-variant">Oda No</span>{{ $reservation->roomNumber?->number }}</p>
                <p><span class="label-caps block text-on-surface-variant">Tarih</span>{{ $reservation->check_in->format('d.m.Y') }} - {{ $reservation->check_out->format('d.m.Y') }}</p>
                <p><span class="label-caps block text-on-surface-variant">Toplam</span>{{ $reservation->formattedTotal() }}</p>
            </div>
        </section>
    </div>
</x-layouts.admin>
