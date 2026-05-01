<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\RoomNumber;
use App\Models\RoomType;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function create(Request $request, RoomType $room)
    {
        abort_unless($room->is_active, 404);

        $checkIn = $request->input('check_in', now()->addDay()->toDateString());
        $checkOut = $request->input('check_out', now()->addDays(4)->toDateString());

        return view('reservations.create', [
            'room' => $room->load(['roomNumbers' => fn ($query) => $query->where('is_available', true)->orderBy('number')]),
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'adults' => max((int) $request->integer('adults', 2), 1),
            'children' => max((int) $request->integer('children', 0), 0),
        ]);
    }

    public function store(Request $request, RoomType $room)
    {
        abort_unless($room->is_active, 404);

        $validated = $request->validate([
            'room_number_id' => ['required', Rule::exists('room_numbers', 'id')->where('room_type_id', $room->id)],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'tc_identity' => ['required', 'digits:11'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:120'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['required', 'integer', 'min:1', 'max:'.$room->capacity_adults],
            'children' => ['nullable', 'integer', 'min:0', 'max:'.$room->capacity_children],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $checkIn = CarbonImmutable::parse($validated['check_in'])->startOfDay();
        $checkOut = CarbonImmutable::parse($validated['check_out'])->startOfDay();
        $nights = $checkIn->diffInDays($checkOut);
        $roomNumber = RoomNumber::query()->whereKey($validated['room_number_id'])->firstOrFail();

        $overlapExists = Reservation::query()
            ->where('room_number_id', $roomNumber->id)
            ->whereIn('status', [Reservation::STATUS_PENDING_PAYMENT, Reservation::STATUS_CONFIRMED])
            ->whereDate('check_in', '<', $checkOut)
            ->whereDate('check_out', '>', $checkIn)
            ->exists();

        if ($overlapExists) {
            return back()
                ->withErrors(['room_number_id' => 'Seçtiğiniz oda bu tarih aralığında müsait değil.'])
                ->withInput();
        }

        $accommodationTotal = $room->price_per_night * $nights;
        $taxTotal = $room->tax_fee * $nights;

        $reservation = Reservation::create([
            'room_type_id' => $room->id,
            'room_number_id' => $roomNumber->id,
            'reference_code' => $this->makeReferenceCode(),
            'status' => Reservation::STATUS_PENDING_PAYMENT,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'tc_identity' => $validated['tc_identity'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => $nights,
            'adults' => (int) $validated['adults'],
            'children' => (int) ($validated['children'] ?? 0),
            'accommodation_total' => $accommodationTotal,
            'tax_total' => $taxTotal,
            'total_amount' => $accommodationTotal + $taxTotal,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('reservations.payment', $reservation->reference_code);
    }

    public function payment(string $reference)
    {
        return view('reservations.payment', [
            'reservation' => $this->findReservation($reference),
        ]);
    }

    public function confirmation(string $reference)
    {
        return view('reservations.confirmation', [
            'reservation' => $this->findReservation($reference),
        ]);
    }

    private function findReservation(string $reference): Reservation
    {
        return Reservation::query()
            ->where('reference_code', $reference)
            ->with(['roomType', 'roomNumber'])
            ->firstOrFail();
    }

    private function makeReferenceCode(): string
    {
        do {
            $code = 'KOG-'.strtoupper(Str::random(6));
        } while (Reservation::where('reference_code', $code)->exists());

        return $code;
    }
}
