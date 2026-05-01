<x-layouts.admin title="Rezervasyonlar - Admin">
    <div class="mb-8 flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <h1 class="font-display text-h1 text-primary">Rezervasyonlar</h1>
            <p class="text-on-surface-variant">IBAN ödemeleri buradan manuel onaylanır.</p>
        </div>
        <form>
            <select name="status" class="border border-outline-variant bg-white p-3" onchange="this.form.submit()">
                <option value="">Tüm Durumlar</option>
                <option value="pending_payment" @selected(request('status') === 'pending_payment')>Ödeme Bekliyor</option>
                <option value="confirmed" @selected(request('status') === 'confirmed')>Onaylı</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>İptal</option>
            </select>
        </form>
    </div>
    <div class="overflow-x-auto border border-outline-variant/30 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="label-caps border-b border-outline-variant/30 text-on-surface-variant">
                <tr><th class="p-4">Referans</th><th>Misafir</th><th>Oda</th><th>Tarih</th><th>Durum</th><th>Tutar</th></tr>
            </thead>
            <tbody>
                @foreach ($reservations as $reservation)
                    <tr class="border-b border-outline-variant/20">
                        <td class="p-4"><a class="text-secondary hover:text-primary" href="{{ route('admin.reservations.show', $reservation) }}">{{ $reservation->reference_code }}</a></td>
                        <td>{{ $reservation->guestName() }}<br><span class="text-on-surface-variant">{{ $reservation->phone }}</span></td>
                        <td>{{ $reservation->roomType?->name }}<br><span class="text-on-surface-variant">{{ $reservation->roomNumber?->number }}</span></td>
                        <td>{{ $reservation->check_in->format('d.m.Y') }} - {{ $reservation->check_out->format('d.m.Y') }}</td>
                        <td>{{ $reservation->status }}</td>
                        <td>{{ $reservation->formattedTotal() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $reservations->links() }}</div>
</x-layouts.admin>
