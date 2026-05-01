<x-layouts.admin title="Oda Tipleri - Admin">
    <div class="mb-8 flex items-end justify-between gap-6">
        <div>
            <h1 class="font-display text-h1 text-primary">Oda Tipleri</h1>
            <p class="text-on-surface-variant">Public oda sayfalarını besleyen ana oda kayıtları.</p>
        </div>
        <a href="{{ route('admin.room-types.create') }}" class="bg-primary px-5 py-3 text-on-primary hover:bg-primary-container">Yeni Oda Tipi</a>
    </div>
    <div class="border border-outline-variant/30 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="label-caps border-b border-outline-variant/30 text-on-surface-variant">
                <tr><th class="p-4">Oda</th><th>Fiyat</th><th>Numara</th><th>Aktif</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($rooms as $room)
                    <tr class="border-b border-outline-variant/20">
                        <td class="p-4">
                            <strong class="block">{{ $room->name }}</strong>
                            <span class="text-on-surface-variant">{{ $room->slug }}</span>
                        </td>
                        <td>{{ $room->formattedPrice() }}</td>
                        <td>{{ $room->room_numbers_count }}</td>
                        <td>{{ $room->is_active ? 'Evet' : 'Hayır' }}</td>
                        <td class="text-right">
                            <a class="mr-4 text-secondary" href="{{ route('admin.room-types.edit', $room) }}">Düzenle</a>
                            <form method="POST" action="{{ route('admin.room-types.destroy', $room) }}" class="inline" onsubmit="return confirm('Silinsin mi?')">
                                @csrf @method('DELETE')
                                <button class="text-error">Sil</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $rooms->links() }}</div>
</x-layouts.admin>
