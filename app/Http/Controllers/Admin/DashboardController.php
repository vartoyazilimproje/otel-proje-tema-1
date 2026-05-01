<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\RoomNumber;
use App\Models\RoomType;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard.index', [
            'roomCount' => RoomType::count(),
            'roomNumberCount' => RoomNumber::count(),
            'pendingCount' => Reservation::where('status', Reservation::STATUS_PENDING_PAYMENT)->count(),
            'confirmedCount' => Reservation::where('status', Reservation::STATUS_CONFIRMED)->count(),
            'latestReservations' => Reservation::with(['roomType', 'roomNumber'])->latest()->take(8)->get(),
        ]);
    }
}
