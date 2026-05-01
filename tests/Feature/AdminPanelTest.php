<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_required_for_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_update_reservation_status(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@kogsuitotel.com')->firstOrFail();

        $this->post('/rezervasyon/zirve-suit', [
            'room_number_id' => \App\Models\RoomType::where('slug', 'zirve-suit')->first()->roomNumbers()->first()->id,
            'first_name' => 'Mehmet',
            'last_name' => 'Kaya',
            'tc_identity' => '12345678901',
            'phone' => '+90 555 222 33 44',
            'email' => 'mehmet@example.com',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'adults' => 2,
            'children' => 0,
        ]);

        $reservation = Reservation::firstOrFail();

        $response = $this->actingAs($admin)->patch(route('admin.reservations.status', $reservation), [
            'status' => Reservation::STATUS_CONFIRMED,
        ]);

        $response->assertRedirect(route('admin.reservations.show', $reservation));
        $this->assertSame(Reservation::STATUS_CONFIRMED, $reservation->fresh()->status);
        $this->assertNotNull($reservation->fresh()->confirmed_at);
    }
}
