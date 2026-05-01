<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index()
    {
        return view('admin.room-types.index', [
            'rooms' => RoomType::withCount('roomNumbers')->orderBy('sort_order')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.room-types.form', [
            'room' => new RoomType(['is_active' => true, 'capacity_adults' => 2, 'capacity_children' => 0]),
            'amenities' => Amenity::orderBy('sort_order')->get(),
            'selectedAmenities' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['gallery_images'] = $this->galleryImages($request->input('gallery_images'));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $room = RoomType::create($data);
        $room->amenities()->sync($request->input('amenities', []));

        return redirect()->route('admin.room-types.index')->with('status', 'Oda tipi oluşturuldu.');
    }

    public function edit(RoomType $roomType)
    {
        return view('admin.room-types.form', [
            'room' => $roomType,
            'amenities' => Amenity::orderBy('sort_order')->get(),
            'selectedAmenities' => $roomType->amenities()->pluck('amenities.id')->all(),
        ]);
    }

    public function update(Request $request, RoomType $roomType)
    {
        $data = $this->validated($request, $roomType);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['gallery_images'] = $this->galleryImages($request->input('gallery_images'));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $roomType->update($data);
        $roomType->amenities()->sync($request->input('amenities', []));

        return redirect()->route('admin.room-types.index')->with('status', 'Oda tipi güncellendi.');
    }

    public function destroy(RoomType $roomType)
    {
        $roomType->delete();

        return redirect()->route('admin.room-types.index')->with('status', 'Oda tipi silindi.');
    }

    private function validated(Request $request, ?RoomType $room = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', Rule::unique('room_types', 'slug')->ignore($room)],
            'subtitle' => ['nullable', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:500'],
            'long_description' => ['nullable', 'string'],
            'price_per_night' => ['required', 'integer', 'min:0'],
            'tax_fee' => ['required', 'integer', 'min:0'],
            'size_sqm' => ['required', 'integer', 'min:1'],
            'bed_type' => ['required', 'string', 'max:120'],
            'view_type' => ['required', 'string', 'max:80'],
            'capacity_adults' => ['required', 'integer', 'min:1', 'max:10'],
            'capacity_children' => ['required', 'integer', 'min:0', 'max:10'],
            'hero_image_url' => ['required', 'url'],
            'card_image_url' => ['required', 'url'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'amenities' => ['array'],
            'amenities.*' => ['integer', 'exists:amenities,id'],
        ]);
    }

    private function galleryImages(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
