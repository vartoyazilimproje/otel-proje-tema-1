<x-layouts.public title="{{ $room->name }} - Koğ Suit Otel" active="rooms">
    <section class="mx-auto max-w-[1408px] px-margin-mobile pt-32 pb-section-gap md:px-margin-desktop">
        <nav class="mb-8 flex items-center gap-2 text-body-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary">Ana Sayfa</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a href="{{ route('rooms.index') }}" class="hover:text-primary">Odalar</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface">{{ $room->name }}</span>
        </nav>

        @php($gallery = $room->gallery_images ?: [$room->hero_image_url, $room->card_image_url])
        <div class="mb-16 grid gap-2 md:grid-cols-12 md:h-[500px]">
            <div class="h-[320px] overflow-hidden md:col-span-8 md:h-full">
                <img src="{{ $room->hero_image_url }}" alt="{{ $room->name }}" class="h-full w-full object-cover">
            </div>
            <div class="grid h-[320px] grid-cols-2 gap-2 md:col-span-4 md:h-full md:grid-cols-1">
                <img src="{{ $gallery[1] ?? $room->card_image_url }}" alt="{{ $room->name }} banyo" class="h-full w-full object-cover">
                <div class="relative overflow-hidden">
                    <img src="{{ $gallery[2] ?? $room->card_image_url }}" alt="{{ $room->name }} oturma alanı" class="h-full w-full object-cover">
                    <div class="absolute inset-0 flex items-center justify-center bg-primary/30">
                        <span class="label-caps inline-flex items-center gap-2 text-on-primary">
                            <span class="material-symbols-outlined text-[18px]">grid_view</span>
                            Tüm Fotoğraflar
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-gutter lg:grid-cols-12">
            <div class="lg:col-span-8">
                <h1 class="mb-6 font-display text-h1 text-on-surface">{{ $room->subtitle ?: $room->name }}</h1>
                <div class="mb-12 flex flex-wrap gap-4 text-body-sm text-on-surface-variant">
                    <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px]">person</span>{{ $room->capacity_adults }} Yetişkin, {{ $room->capacity_children }} Çocuk</span>
                    <span class="hidden h-5 w-px bg-outline-variant md:block"></span>
                    <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px]">square_foot</span>{{ $room->size_sqm }} m² Alan</span>
                    <span class="hidden h-5 w-px bg-outline-variant md:block"></span>
                    <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[20px]">bed</span>{{ $room->bed_type }}</span>
                </div>

                <section class="mb-12">
                    <h2 class="mb-4 font-display text-h3 text-on-surface">Oda Hakkında</h2>
                    <p class="whitespace-pre-line text-body-md leading-relaxed text-on-surface-variant">{{ $room->long_description }}</p>
                </section>

                <section class="border-t border-outline-variant pt-12">
                    <h2 class="mb-6 font-display text-h3 text-on-surface">Oda İmkanları</h2>
                    <div class="grid gap-x-4 gap-y-6 sm:grid-cols-2 md:grid-cols-3">
                        @foreach ($room->amenities as $amenity)
                            <div class="flex items-center gap-3 text-on-surface-variant">
                                <span class="material-symbols-outlined text-outline">{{ $amenity->icon }}</span>
                                <span>{{ $amenity->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="mt-12 border-t border-outline-variant pt-12">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="font-display text-h3 text-on-surface">Oda Numarası Seçimi</h2>
                        <span class="label-caps rounded-full bg-secondary-container px-3 py-1 text-secondary">Boş Odalar</span>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        @foreach ($room->roomNumbers as $number)
                            <span class="border border-outline-variant px-6 py-4 text-center text-on-surface-variant">
                                <strong class="block font-display text-h3 text-on-surface">{{ $number->number }}</strong>
                                <small class="label-caps">{{ $number->floor_label }}</small>
                            </span>
                        @endforeach
                    </div>
                </section>
            </div>

            <div class="lg:col-span-4">
                <x-booking-summary :room="$room" :check-in="now()->addDay()->toDateString()" :check-out="now()->addDays(4)->toDateString()">
                    <a href="{{ route('reservations.create', $room) }}" class="label-caps mt-3 flex w-full items-center justify-center gap-2 bg-primary px-6 py-4 text-on-primary transition hover:bg-on-surface">
                        Ön Rezervasyon Yap
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </x-booking-summary>
            </div>
        </div>
    </section>
</x-layouts.public>
