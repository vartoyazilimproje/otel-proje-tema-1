@props(['room' => null, 'reservation' => null, 'checkIn' => null, 'checkOut' => null, 'adults' => 2, 'children' => 0])

@php
    $room = $room ?: $reservation->roomType;
    $checkInDate = $reservation?->check_in ?: \Carbon\Carbon::parse($checkIn);
    $checkOutDate = $reservation?->check_out ?: \Carbon\Carbon::parse($checkOut);
    $nights = $reservation?->nights ?: max($checkInDate->diffInDays($checkOutDate), 1);
    $accommodation = $reservation?->accommodation_total ?: $room->price_per_night * $nights;
    $tax = $reservation?->tax_total ?: $room->tax_fee * $nights;
    $total = $reservation?->total_amount ?: $accommodation + $tax;
@endphp

<aside class="sticky top-32 border border-outline-variant/30 bg-surface-container-low p-8 shadow-soft">
    <h3 class="mb-6 border-b border-outline-variant/30 pb-4 font-display text-h3 text-on-surface">Rezervasyon Özeti</h3>
    <img src="{{ $room->card_image_url }}" alt="{{ $room->name }}" class="mb-6 aspect-[4/3] w-full object-cover">
    <div class="mb-5 flex items-start justify-between gap-4">
        <div>
            <p class="text-body-lg font-semibold text-on-surface">{{ $room->name }}</p>
            @if ($reservation?->roomNumber)
                <p class="text-body-sm text-on-surface-variant">Oda No: {{ $reservation->roomNumber->number }}</p>
            @endif
        </div>
        <span class="label-caps bg-secondary-container px-2 py-1 text-secondary">{{ $reservation?->adults ?? $adults }} Yetişkin</span>
    </div>
    <div class="space-y-3 border-y border-outline-variant/30 py-5 text-body-sm">
        <div class="flex justify-between gap-4"><span class="text-on-surface-variant">Giriş</span><span class="text-right">{{ $checkInDate->translatedFormat('d F Y') }}, 14:00</span></div>
        <div class="flex justify-between gap-4"><span class="text-on-surface-variant">Çıkış</span><span class="text-right">{{ $checkOutDate->translatedFormat('d F Y') }}, 11:00</span></div>
        <div class="flex justify-between gap-4 pt-2"><span class="text-on-surface-variant">Süre</span><span>{{ $nights }} Gece</span></div>
    </div>
    <div class="space-y-3 py-5">
        <div class="flex justify-between"><span class="text-on-surface-variant">Konaklama Bedeli</span><span>₺{{ number_format($accommodation, 0, ',', '.') }}</span></div>
        <div class="flex justify-between"><span class="text-on-surface-variant">Vergiler & Harçlar</span><span>₺{{ number_format($tax, 0, ',', '.') }}</span></div>
        <div class="flex justify-between border-t border-outline-variant/40 pt-5 font-display text-h3 text-primary"><span>Toplam</span><span>₺{{ number_format($total, 0, ',', '.') }}</span></div>
    </div>
    {{ $slot }}
    <p class="mt-5 flex items-center justify-center gap-2 text-center text-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-sm">lock</span>
        Kişisel bilgileriniz SSL ile korunur.
    </p>
</aside>
