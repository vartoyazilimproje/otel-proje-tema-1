<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_create_pending_iban_reservation(): void
    {
        $this->seed();

        $room = RoomType::where('slug', 'zirve-suit')->with('roomNumbers')->firstOrFail();
        $roomNumber = $room->roomNumbers->first();

        $response = $this->post(route('reservations.store', $room), [
            'room_number_id' => $roomNumber->id,
            'first_name' => 'Ayşe',
            'last_name' => 'Yılmaz',
            'tc_identity' => '12345678901',
            'phone' => '+90 555 111 22 33',
            'email' => 'ayse@example.com',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'adults' => 2,
            'children' => 0,
        ]);

        $reservation = Reservation::firstOrFail();

        $response->assertRedirect(route('reservations.payment', $reservation->reference_code));
        $this->assertSame(Reservation::STATUS_PENDING_PAYMENT, $reservation->status);
        $this->assertStringStartsWith('KOG-', $reservation->reference_code);
        $this->assertSame(3, $reservation->nights);
    }

    public function test_reservation_requires_valid_identity_and_dates(): void
    {
        $this->seed();

        $room = RoomType::where('slug', 'zirve-suit')->with('roomNumbers')->firstOrFail();

        $response = $this->post(route('reservations.store', $room), [
            'room_number_id' => $room->roomNumbers->first()->id,
            'first_name' => 'Ali',
            'last_name' => 'Demir',
            'tc_identity' => '123',
            'phone' => '+90 555 111 22 33',
            'email' => 'ali@example.com',
            'check_in' => now()->addDays(4)->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'adults' => 2,
            'children' => 0,
        ]);

        $response->assertSessionHasErrors(['tc_identity', 'check_out']);
    }
}
