<x-layouts.public title="Koğ Suit Otel - Varto, Muş" active="home">
    <section class="relative flex h-[780px] items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 bg-surface-container-low">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBt_GFL4Qonc8_5TXl5ialX9CfUBmrPgkHwyuRT9cwZ6tnQx88sJ47TZo_XGy8zs8Rllz7jBHCtW3G3DZwD7pU_opoUrw3YXct0LGwpWLw5vS93oPVNtQURuOgwmFmQ02P_kLDZsXF962YgzbRq0CvAqTay2vbgWrLMALku3cQlRK6seeh-znlo1JH490tptm0B5CLdcWuGee_FCJpGG6a7QG3X_yHS7zeg8Bamc-y4EoANgCa0LyhwGiR14Xjrro1nerkaWp1ilSE" alt="Koğ Suit Otel dağ manzarası" class="h-full w-full object-cover opacity-80 mix-blend-multiply">
        </div>
        <div class="relative z-10 px-margin-mobile text-center text-white">
            <h1 class="mb-6 font-display text-display-lg drop-shadow-md md:text-[56px]">Konforun Yeni Adresi</h1>
            <p class="mx-auto mb-12 max-w-2xl text-body-lg text-white/90">Muş Varto'nun kalbinde, doğanın sükunetiyle modern mimarinin buluştuğu seçkin bir konaklama deneyimi.</p>
        </div>
        <form action="{{ route('rooms.index') }}" class="absolute bottom-0 flex w-full justify-center px-margin-mobile md:bottom-12">
            <div class="grid w-full max-w-4xl gap-4 border border-outline-variant/30 bg-surface p-5 shadow-soft md:grid-cols-[1fr_1fr_auto] md:p-6">
                <label class="border-b border-outline-variant/30 pb-4 md:border-b-0 md:border-r md:pb-0 md:pr-6">
                    <span class="label-caps mb-2 block text-on-surface-variant">Giriş</span>
                    <input type="date" name="check_in" class="field-line" value="{{ now()->addDay()->toDateString() }}">
                </label>
                <label class="border-b border-outline-variant/30 pb-4 md:border-b-0 md:border-r md:pb-0 md:pr-6">
                    <span class="label-caps mb-2 block text-on-surface-variant">Çıkış</span>
                    <input type="date" name="check_out" class="field-line" value="{{ now()->addDays(4)->toDateString() }}">
                </label>
                <button class="bg-secondary px-8 py-3 text-on-secondary transition hover:bg-on-secondary-container">Müsaitlik Ara</button>
            </div>
        </form>
    </section>

    <section class="section-frame py-section-gap">
        <div class="grid items-center gap-16 md:grid-cols-2">
            <div>
                <h2 class="mb-6 font-display text-h2 text-on-surface">Varto'nun Doğasıyla Bütünleşen Bir Sığınak</h2>
                <p class="mb-6 text-body-md leading-relaxed text-on-surface-variant">Koğ Suit Otel, dağların doğal güzelliğini butik bir konforla harmanlıyor. Minimalist tasarım anlayışımız, dikkatinizi iç mekanın dinginliğine ve dış dünyanın ihtişamına yönlendirmek için kurgulandı.</p>
                <a href="{{ route('pages.about-contact') }}" class="label-caps inline-flex items-center border-b border-on-surface pb-1 text-on-surface hover:border-secondary hover:text-secondary">
                    Hakkımızda daha fazla bilgi
                    <span class="material-symbols-outlined ml-2 text-[16px]">arrow_forward</span>
                </a>
            </div>
            <div class="h-[500px] overflow-hidden border border-outline-variant/20">
                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBa6diZtYs3zo0sPAvpJsVDZ6mB1YKdd0UzLfjkWzcv-sx349SEAa9mvn-4u7pJi7cvM9lJeHPAYv-BaCE9lTuZTNhyzHkkaptRYnvfRcm5o12_cwKspda4hHB8MZij2j9b8wcJ5oFC315gC16WJfjG-OSmRQmNjxtPOVvQj-SotDTSkXSC-2azpsCAh027qCjlMGK9ouf9rnZv8VKJltsQpbJf79xPNrGoCSwF430nADSifbvyYZFT6fv0y7f3VuJkNYdpgE94cpo" alt="Koğ Suit Otel lobi" class="h-full w-full object-cover">
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-section-gap">
        <div class="section-frame">
            <div class="mb-12 flex items-end justify-between gap-6">
                <h2 class="font-display text-h2 text-on-surface">Öne Çıkan Odalar</h2>
                <a href="{{ route('rooms.index') }}" class="label-caps hidden items-center text-on-surface-variant hover:text-on-surface md:inline-flex">
                    Tüm odaları gör
                    <span class="material-symbols-outlined ml-2 text-[16px]">arrow_forward</span>
                </a>
            </div>
            <div class="grid gap-8 md:grid-cols-3">
                @foreach ($featuredRooms as $room)
                    <div class="group">
                        <a href="{{ route('rooms.show', $room) }}" class="mb-4 block h-[300px] overflow-hidden border border-outline-variant/20">
                            <img src="{{ $room->card_image_url }}" alt="{{ $room->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </a>
                        <h3 class="mb-2 font-display text-h3 text-on-surface">{{ $room->name }}</h3>
                        <p class="text-body-sm text-on-surface-variant">{{ $room->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="olanaklar" class="section-frame py-section-gap">
        <h2 class="mb-12 text-center font-display text-h2 text-on-surface">Temel Özellikler</h2>
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($amenities as $amenity)
                <x-amenity-card :amenity="$amenity" />
            @endforeach
        </div>
    </section>
</x-layouts.public>
