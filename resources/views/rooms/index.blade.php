<x-layouts.public title="Odalarımız - Koğ Suit Otel" active="rooms">
    <section class="section-frame pt-32 pb-section-gap">
        <div class="mb-16">
            <h1 class="mb-4 font-display text-display-lg text-primary">Süitler ve Odalar</h1>
            <p class="mb-12 max-w-2xl text-body-lg text-on-surface-variant">Varto'nun kalbinde doğal zarafeti keşfedin. Her alan, doğanın güzelliğini tavizsiz konforla harmanlamak için tasarlandı.</p>
            <form class="flex flex-col gap-6 border-t border-outline-variant pt-8 md:flex-row md:items-end">
                <label class="w-full md:w-1/3">
                    <span class="label-caps mb-2 block text-on-surface-variant">Manzara</span>
                    <select name="view" class="w-full border-0 border-b border-outline-variant bg-surface-container px-4 py-3 focus:border-primary focus:ring-0">
                        <option value="">Tüm Odalar</option>
                        @foreach ($views as $view)
                            <option value="{{ $view }}" @selected(request('view') === $view)>{{ $view }} Manzaralı</option>
                        @endforeach
                    </select>
                </label>
                <label class="w-full md:w-1/3">
                    <span class="label-caps mb-2 block text-on-surface-variant">Fiyat Aralığı</span>
                    <select name="price" class="w-full border-0 border-b border-outline-variant bg-surface-container px-4 py-3 focus:border-primary focus:ring-0">
                        <option value="">Tüm Fiyatlar</option>
                        <option value="low" @selected(request('price') === 'low')>₺2000 Altı</option>
                        <option value="mid" @selected(request('price') === 'mid')>₺2000 - ₺4000 Arası</option>
                        <option value="high" @selected(request('price') === 'high')>₺4000 Üzeri</option>
                    </select>
                </label>
                <button class="label-caps inline-flex justify-center gap-2 border border-outline-variant bg-surface-container-high px-8 py-3 text-on-surface transition hover:bg-surface-container-highest">
                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                    Filtrele
                </button>
            </form>
        </div>

        <div class="grid gap-12 lg:grid-cols-2">
            @forelse ($rooms as $room)
                <x-room-card :room="$room" />
            @empty
                <p class="border border-outline-variant bg-white p-8 text-on-surface-variant">Bu filtrelerle eşleşen oda bulunamadı.</p>
            @endforelse
        </div>
    </section>
</x-layouts.public>
