<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = RoomType::query()
            ->where('is_active', true)
            ->when($request->filled('view'), fn ($query) => $query->where('view_type', $request->string('view')))
            ->when($request->filled('price'), function ($query) use ($request) {
                return match ($request->string('price')->toString()) {
                    'low' => $query->where('price_per_night', '<', 2000),
                    'mid' => $query->whereBetween('price_per_night', [2000, 4000]),
                    'high' => $query->where('price_per_night', '>', 4000),
                    default => $query,
                };
            })
            ->orderBy('sort_order')
            ->with('amenities')
            ->get();

        return view('rooms.index', [
            'rooms' => $rooms,
            'views' => RoomType::query()->where('is_active', true)->distinct()->pluck('view_type')->filter()->values(),
        ]);
    }

    public function show(RoomType $room)
    {
        abort_unless($room->is_active, 404);

        return view('rooms.show', [
            'room' => $room->load(['amenities', 'roomNumbers' => fn ($query) => $query->orderBy('number')]),
        ]);
    }
}
