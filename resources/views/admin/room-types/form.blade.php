<x-layouts.admin title="Oda Tipi - Admin">
    <h1 class="mb-8 font-display text-h1 text-primary">{{ $room->exists ? 'Oda Tipini Düzenle' : 'Yeni Oda Tipi' }}</h1>
    <form method="POST" action="{{ $room->exists ? route('admin.room-types.update', $room) : route('admin.room-types.store') }}" class="grid gap-8">
        @csrf
        @if ($room->exists)
            @method('PUT')
        @endif
        <section class="grid gap-6 border border-outline-variant/30 bg-white p-6 md:grid-cols-2">
            <x-form-field name="name" label="Oda Adı" :value="$room->name" />
            <x-form-field name="slug" label="Slug" :value="$room->slug" />
            <x-form-field name="subtitle" label="Alt Başlık" :value="$room->subtitle" />
            <x-form-field name="view_type" label="Manzara" :value="$room->view_type" />
            <x-form-field name="price_per_night" label="Gecelik Fiyat" type="number" :value="$room->price_per_night" />
            <x-form-field name="tax_fee" label="Gecelik Vergi/Harç" type="number" :value="$room->tax_fee" />
            <x-form-field name="size_sqm" label="Metrekare" type="number" :value="$room->size_sqm" />
            <x-form-field name="bed_type" label="Yatak Tipi" :value="$room->bed_type" />
            <x-form-field name="capacity_adults" label="Yetişkin Kapasitesi" type="number" :value="$room->capacity_adults" />
            <x-form-field name="capacity_children" label="Çocuk Kapasitesi" type="number" :value="$room->capacity_children" />
            <x-form-field name="sort_order" label="Sıralama" type="number" :value="$room->sort_order" />
            <div class="flex items-center gap-6 pt-7">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $room->is_featured))> Öne çıkan</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $room->exists ? $room->is_active : true))> Aktif</label>
            </div>
        </section>
        <section class="grid gap-6 border border-outline-variant/30 bg-white p-6">
            <x-form-field name="hero_image_url" label="Hero Görsel URL" :value="$room->hero_image_url" />
            <x-form-field name="card_image_url" label="Kart Görsel URL" :value="$room->card_image_url" />
            <label>
                <span class="label-caps mb-2 block text-on-surface-variant">Galeri Görselleri</span>
                <textarea name="gallery_images" rows="4" class="w-full border border-outline-variant p-4">{{ old('gallery_images', implode(PHP_EOL, $room->gallery_images ?? [])) }}</textarea>
            </label>
            <label>
                <span class="label-caps mb-2 block text-on-surface-variant">Kısa Açıklama</span>
                <textarea name="description" rows="3" class="w-full border border-outline-variant p-4">{{ old('description', $room->description) }}</textarea>
                @error('description')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </label>
            <label>
                <span class="label-caps mb-2 block text-on-surface-variant">Uzun Açıklama</span>
                <textarea name="long_description" rows="6" class="w-full border border-outline-variant p-4">{{ old('long_description', $room->long_description) }}</textarea>
            </label>
        </section>
        <section class="border border-outline-variant/30 bg-white p-6">
            <h2 class="mb-4 font-display text-h3">Olanaklar</h2>
            <div class="grid gap-3 md:grid-cols-3">
                @foreach ($amenities as $amenity)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" @checked(in_array($amenity->id, old('amenities', $selectedAmenities), true))>
                        {{ $amenity->name }}
                    </label>
                @endforeach
            </div>
        </section>
        <div class="flex gap-4">
            <button class="bg-primary px-6 py-3 text-on-primary">Kaydet</button>
            <a href="{{ route('admin.room-types.index') }}" class="border border-outline-variant px-6 py-3">Vazgeç</a>
        </div>
    </form>
</x-layouts.admin>
