@props(['room'])

<article class="group flex h-full flex-col overflow-hidden border border-outline-variant bg-surface transition duration-500 hover:shadow-soft">
    <a href="{{ route('rooms.show', $room) }}" class="block h-[320px] overflow-hidden">
        <img src="{{ $room->card_image_url }}" alt="{{ $room->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
    </a>
    <div class="flex flex-1 flex-col p-8">
        <div class="mb-4 flex items-start justify-between gap-6">
            <h2 class="font-display text-h2 text-primary">{{ $room->name }}</h2>
            <div class="text-right">
                <span class="block font-display text-h3 text-primary">{{ $room->formattedPrice() }}</span>
                <span class="text-body-sm text-on-surface-variant">gecelik</span>
            </div>
        </div>
        <p class="mb-6 flex-1 text-body-md text-on-surface-variant">{{ $room->description }}</p>
        <div class="mb-8 flex flex-wrap gap-5 border-y border-surface-container-high py-4 text-body-sm text-on-surface">
            <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px] text-on-surface-variant">square_foot</span>{{ $room->size_sqm }} m²</span>
            <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px] text-on-surface-variant">bed</span>{{ $room->bed_type }}</span>
            <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px] text-on-surface-variant">landscape</span>{{ $room->view_type }}</span>
        </div>
        <div class="mt-auto grid gap-4 sm:grid-cols-2">
            <a href="{{ route('rooms.show', $room) }}" class="label-caps flex items-center justify-center border border-outline-variant bg-surface-container px-5 py-4 text-on-surface transition hover:bg-surface-container-highest">Detaylar</a>
            <a href="{{ route('reservations.create', $room) }}" class="label-caps flex items-center justify-center bg-secondary px-5 py-4 text-on-secondary transition hover:bg-on-secondary-container">Rezervasyon Yap</a>
        </div>
    </div>
</article>
