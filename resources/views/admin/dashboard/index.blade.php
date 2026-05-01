<x-layouts.admin title="Dashboard - Koğ Suit Otel">
    <div class="mb-8 flex items-end justify-between gap-6">
        <div>
            <h1 class="font-display text-h1 text-primary">Dashboard</h1>
            <p class="text-on-surface-variant">Koğ Suit Otel operasyon özeti.</p>
        </div>
    </div>
    <div class="grid gap-4 md:grid-cols-4">
        @foreach ([
            'Oda Tipi' => $roomCount,
            'Oda Numarası' => $roomNumberCount,
            'Ödeme Bekleyen' => $pendingCount,
            'Onaylı' => $confirmedCount,
        ] as $label => $value)
            <div class="border border-outline-variant/30 bg-white p-6">
                <span class="label-caps text-on-surface-variant">{{ $label }}</span>
                <strong class="mt-4 block font-display text-h2 text-primary">{{ $value }}</strong>
            </div>
        @endforeach
    </div>
    <section class="mt-10 border border-outline-variant/30 bg-white p-6">
        <h2 class="mb-6 font-display text-h3">Son Rezervasyonlar</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="label-caps border-b border-outline-variant/30 text-on-surface-variant">
                    <tr><th class="py-3">Referans</th><th>Misafir</th><th>Oda</th><th>Durum</th><th>Tutar</th></tr>
                </thead>
                <tbody>
                    @foreach ($latestReservations as $reservation)
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-3"><a class="text-secondary hover:text-primary" href="{{ route('admin.reservations.show', $reservation) }}">{{ $reservation->reference_code }}</a></td>
                            <td>{{ $reservation->guestName() }}</td>
                            <td>{{ $reservation->roomType?->name }}</td>
                            <td>{{ $reservation->status }}</td>
                            <td>{{ $reservation->formattedTotal() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
