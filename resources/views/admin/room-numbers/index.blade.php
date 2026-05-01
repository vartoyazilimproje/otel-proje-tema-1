<x-layouts.admin title="Oda Numaraları - Admin">
    <h1 class="mb-8 font-display text-h1 text-primary">Oda Numaraları</h1>
    <form method="POST" action="{{ route('admin.room-numbers.store') }}" class="mb-8 grid gap-4 border border-outline-variant/30 bg-white p-6 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">
        @csrf
        <label>
            <span class="label-caps mb-2 block text-on-surface-variant">Oda Tipi</span>
            <select name="room_type_id" class="w-full border border-outline-variant p-3">
                @foreach ($roomTypes as $roomType)
                    <option value="{{ $roomType->id }}">{{ $roomType->name }}</option>
                @endforeach
            </select>
        </label>
        <x-form-field name="number" label="Oda No" />
        <x-form-field name="floor_label" label="Kat" placeholder="1. Kat" />
        <label class="flex items-center gap-2 pb-3"><input type="checkbox" name="is_available" value="1" checked> Müsait</label>
        <button class="bg-primary px-6 py-3 text-on-primary md:col-span-4">Oda Numarası Ekle</button>
    </form>

    <div class="space-y-3">
        @foreach ($numbers as $number)
            <form method="POST" action="{{ route('admin.room-numbers.update', $number) }}" class="grid gap-4 border border-outline-variant/30 bg-white p-4 md:grid-cols-[1fr_120px_120px_auto_auto] md:items-center">
                @csrf @method('PUT')
                <select name="room_type_id" class="border border-outline-variant p-3">
                    @foreach ($roomTypes as $roomType)
                        <option value="{{ $roomType->id }}" @selected($number->room_type_id === $roomType->id)>{{ $roomType->name }}</option>
                    @endforeach
                </select>
                <input name="number" value="{{ old('number', $number->number) }}" class="border border-outline-variant p-3">
                <input name="floor_label" value="{{ old('floor_label', $number->floor_label) }}" class="border border-outline-variant p-3">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_available" value="1" @checked($number->is_available)> Müsait</label>
                <div class="flex gap-3">
                    <button class="text-secondary">Kaydet</button>
                    <button form="delete-room-number-{{ $number->id }}" class="text-error" type="submit">Sil</button>
                </div>
            </form>
            <form id="delete-room-number-{{ $number->id }}" method="POST" action="{{ route('admin.room-numbers.destroy', $number) }}" onsubmit="return confirm('Silinsin mi?')">
                @csrf @method('DELETE')
            </form>
        @endforeach
    </div>
    <div class="mt-6">{{ $numbers->links() }}</div>
</x-layouts.admin>
