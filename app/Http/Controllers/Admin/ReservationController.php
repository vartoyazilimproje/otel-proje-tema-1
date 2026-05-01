<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.reservations.index', [
            'reservations' => Reservation::query()
                ->with(['roomType', 'roomNumber'])
                ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
                ->latest()
                ->paginate(30)
                ->withQueryString(),
        ]);
    }

    public function show(Reservation $reservation)
    {
        return view('admin.reservations.show', [
            'reservation' => $reservation->load(['roomType', 'roomNumber']),
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                Reservation::STATUS_PENDING_PAYMENT,
                Reservation::STATUS_CONFIRMED,
                Reservation::STATUS_CANCELLED,
            ])],
        ]);

        $reservation->status = $data['status'];
        $reservation->paid_at = $data['status'] === Reservation::STATUS_CONFIRMED ? now() : $reservation->paid_at;
        $reservation->confirmed_at = $data['status'] === Reservation::STATUS_CONFIRMED ? now() : null;
        $reservation->save();

        return redirect()->route('admin.reservations.show', $reservation)->with('status', 'Rezervasyon durumu güncellendi.');
    }
}
