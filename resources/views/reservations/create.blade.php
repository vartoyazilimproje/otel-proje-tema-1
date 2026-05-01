<x-layouts.booking title="Ön Rezervasyon - Koğ Suit Otel" step="Ön Rezervasyon">
    <section class="section-frame grid gap-gutter py-16 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <h1 class="mb-4 font-display text-h1 text-on-surface">Müşteri Bilgileri</h1>
            <p class="mb-8 text-body-md text-on-surface-variant">Ön rezervasyonunuzu tamamlamak için bilgilerinizi eksiksiz doldurun. Ödeme IBAN üzerinden manuel onaylanacaktır.</p>

            @if ($errors->any())
                <div class="mb-6 border border-error/30 bg-error/5 p-4 text-sm text-error">
                    Lütfen formdaki alanları kontrol edin.
                </div>
            @endif

            <form id="reservation-form" method="POST" action="{{ route('reservations.store', $room) }}" class="grid gap-10">
                @csrf
                <section class="border border-outline-variant/30 bg-white p-8">
                    <h2 class="mb-6 font-display text-h3">Konaklama Detayları</h2>
                    <div class="grid gap-6 md:grid-cols-2">
                        <x-form-field name="check_in" label="Giriş" type="date" :value="$checkIn" />
                        <x-form-field name="check_out" label="Çıkış" type="date" :value="$checkOut" />
                        <x-form-field name="adults" label="Yetişkin" type="number" :value="$adults" min="1" :max="$room->capacity_adults" />
                        <x-form-field name="children" label="Çocuk" type="number" :value="$children" min="0" :max="$room->capacity_children" />
                    </div>
                </section>

                <section class="border border-outline-variant/30 bg-white p-8">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <h2 class="font-display text-h3">Oda Numarası</h2>
                        <span class="label-caps bg-secondary-container px-3 py-1 text-secondary">Müsait</span>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        @foreach ($room->roomNumbers as $number)
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="room_number_id" value="{{ $number->id }}" @checked(old('room_number_id', $loop->first ? $number->id : null) == $number->id)>
                                <span class="block border border-outline-variant px-6 py-4 text-center text-on-surface-variant transition peer-checked:border-primary peer-checked:bg-primary peer-checked:text-on-primary">
                                    <strong class="block font-display text-h3">{{ $number->number }}</strong>
                                    <small class="label-caps">{{ $number->floor_label }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('room_number_id')
                        <p class="mt-3 text-sm text-error">{{ $message }}</p>
                    @enderror
                </section>

                <section class="grid gap-6 border border-outline-variant/30 bg-white p-8 md:grid-cols-2">
                    <x-form-field name="first_name" label="Ad" placeholder="Adınız" />
                    <x-form-field name="last_name" label="Soyad" placeholder="Soyadınız" />
                    <x-form-field name="tc_identity" label="TC Kimlik No" placeholder="11 haneli TC kimlik numarası" maxlength="11" wrapper-class="md:col-span-2" />
                    <x-form-field name="phone" label="Telefon" type="tel" placeholder="+90 5XX XXX XX XX" />
                    <x-form-field name="email" label="E-posta" type="email" placeholder="ornek@email.com" />
                    <div class="md:col-span-2">
                        <label for="notes" class="label-caps mb-2 block text-on-surface-variant">Not</label>
                        <textarea id="notes" name="notes" rows="4" class="w-full border border-outline-variant bg-transparent p-4 focus:border-primary focus:ring-0" placeholder="Varsa özel talebiniz">{{ old('notes') }}</textarea>
                        @error('notes')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
                    </div>
                </section>
            </form>
        </div>

        <div class="lg:col-span-4">
            <x-booking-summary :room="$room" :check-in="$checkIn" :check-out="$checkOut" :adults="$adults" :children="$children">
                <button form="reservation-form" class="mt-3 flex w-full items-center justify-center gap-2 bg-secondary px-6 py-4 text-on-secondary transition hover:bg-on-secondary-container">
                    Devam Et
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </x-booking-summary>
        </div>
    </section>
</x-layouts.booking>
