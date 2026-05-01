<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\RoomType;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home.index', [
            'featuredRooms' => RoomType::query()
                ->where('is_active', true)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
            'amenities' => Amenity::query()
                ->where('is_highlighted', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
        ]);
    }
}
