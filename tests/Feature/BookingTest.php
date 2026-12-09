<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\Role;
use App\Models\Booking;

class BookingTest extends AppTestCase
{
    public function test_guests_can_open_the_form_but_not_book(): void
    {
        $this->get('/booking')->assertOk();

        $this->post('/bookings', $this->bookingForm())->assertRedirect('/login');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_guest_continue_goes_to_login_and_back_to_step_3(): void
    {
        $url = '/booking/continue?Direction=Arrival&HotelId=1&VehicleTypeId=2';
        $this->get($url)->assertRedirect('/login');

        $customer = $this->user(Role::Customer);
        $response = $this->post('/login', ['email' => $customer->email, 'password' => 'password']);
        $response->assertRedirect($url);

        $this->get($url)->assertRedirect('/booking?Direction=Arrival&HotelId=1&VehicleTypeId=2&step=3');
    }

    public function test_customer_books_and_the_server_sets_the_price(): void
    {
        $customer = $this->user(Role::Customer);

        // A price sent by the browser is ignored
        $response = $this->actingAs($customer)->post('/bookings', $this->bookingForm(['price' => 1, 'Price' => 1]));

        $booking = Booking::firstOrFail();
        $response->assertRedirect("/bookings/{$booking->code}");
        $this->assertSame($customer->id, $booking->user_id);
        $this->assertSame(6000, $booking->price); // EVN → Yerevan center, sedan
        $this->assertSame(BookingStatus::New, $booking->status);
        $this->assertSame(1, $booking->zone_id);
    }

    public function test_tour_price(): void
    {
        $this->actingAs($this->user(Role::Customer))->post('/bookings', $this->bookingForm([
            'Direction' => 'Tour', 'TourId' => 6, 'VehicleTypeId' => 3, 'Passengers' => 10,
        ]))->assertSessionHasNoErrors();

        $this->assertSame(210000, Booking::firstOrFail()->price); // Tatev 70 000 × bus 3
    }

    public function test_route_price_uses_the_road_distance_only_when_it_is_plausible(): void
    {
        $customer = $this->user(Role::Customer);
        $route = [
            'Direction' => 'Route', 'HotelId' => null,
            'FromLat' => 40.1811, 'FromLng' => 44.5136, // Yerevan
            'ToLat' => 40.5326, 'ToLng' => 44.7206,     // Tsaghkadzor, ~43 km straight
            'FromAddress' => 'A', 'ToAddress' => 'B',
        ];

        $this->actingAs($customer)->post('/bookings', $this->bookingForm($route + ['DistanceKm' => 55]))->assertSessionHasNoErrors();
        $this->actingAs($customer)->post('/bookings', $this->bookingForm($route + ['DistanceKm' => 1]))->assertSessionHasNoErrors();

        [$real, $faked] = Booking::orderBy('id')->get()->all();
        $this->assertEquals(55.0, $real->distance_km);
        $this->assertSame(17000, $real->price); // 3000 + 55 × 250 = 16 750 → rounded to 500: 17 000
        // 1 km is far below the straight line, so straight line × 1.3 is used instead
        $this->assertGreaterThan(50, $faked->distance_km);
    }

    public function test_map_point_zone_is_found_by_the_server(): void
    {
        $this->actingAs($this->user(Role::Customer))->post('/bookings', $this->bookingForm([
            'HotelId' => 'map', 'Lat' => 40.79, 'Lng' => 43.85, 'Address' => 'Gyumri street', 'ZoneId' => 1,
        ]))->assertSessionHasNoErrors();

        $this->assertSame(6, Booking::firstOrFail()->zone_id); // Gyumri, not the zone sent by the browser
    }

    public function test_invalid_bookings_are_rejected(): void
    {
        $customer = $this->user(Role::Customer);

        $cases = [
            'too many passengers for a sedan' => ['Passengers' => 5, 'Luggage' => 5],
            'pickup in the past' => ['Date' => now()->subDay()->format('Y-m-d')],
            'terms not accepted' => ['Terms' => null],
            'unknown hotel' => ['HotelId' => '999'],
            'unknown direction' => ['Direction' => 'Teleport'],
        ];

        foreach ($cases as $name => $override) {
            $this->actingAs($customer)->post('/bookings', $this->bookingForm($override))
                ->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_customers_see_and_cancel_only_their_own_bookings(): void
    {
        $owner = $this->user(Role::Customer);
        $other = $this->user(Role::Customer);
        $this->actingAs($owner)->post('/bookings', $this->bookingForm());
        $booking = Booking::firstOrFail();

        $this->actingAs($other)->get("/bookings/{$booking->code}")->assertForbidden();
        $this->actingAs($other)->post("/bookings/{$booking->code}/cancel")->assertForbidden();

        $this->actingAs($owner)->get("/bookings/{$booking->code}")->assertOk();
        $this->actingAs($owner)->post("/bookings/{$booking->code}/cancel")->assertRedirect();
        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);

        // Cancelled: can not cancel again
        $this->actingAs($owner)->post("/bookings/{$booking->code}/cancel")->assertForbidden();
    }

    public function test_account_lists_only_own_bookings(): void
    {
        $owner = $this->user(Role::Customer);
        $this->actingAs($owner)->post('/bookings', $this->bookingForm(['CustomerName' => 'Owner Person']));
        $this->actingAs($this->user(Role::Customer))->post('/bookings', $this->bookingForm(['CustomerName' => 'Someone Else']));

        $this->actingAs($owner)->get('/account')
            ->assertOk()
            ->assertSee('Owner Person')
            ->assertDontSee('Someone Else');
    }

    public function test_partner_books_only_for_its_own_hotel_and_sees_only_those(): void
    {
        $partner = $this->user(Role::Partner, 2);

        // HotelId from the browser is replaced with the partner's hotel
        $this->actingAs($partner)->post('/partner/bookings', $this->bookingForm(['HotelId' => '5']))->assertSessionHasNoErrors();
        $booking = Booking::firstOrFail();
        $this->assertSame(2, $booking->hotel_id);
        $this->assertSame('Partner', $booking->source);

        // No free routes for partners
        $this->actingAs($partner)->post('/partner/bookings', $this->bookingForm(['Direction' => 'Route']))->assertSessionHasErrors('Direction');

        $otherPartner = $this->user(Role::Partner, 1);
        $this->actingAs($otherPartner)->get("/partner/bookings/{$booking->code}")->assertForbidden();
        $this->actingAs($partner)->get("/partner/bookings/{$booking->code}")->assertOk();
    }

    public function test_admin_assigns_a_driver_and_the_driver_moves_the_trip(): void
    {
        $this->actingAs($this->user(Role::Customer))->post('/bookings', $this->bookingForm());
        $booking = Booking::firstOrFail();
        $driver = $this->user(Role::Driver);
        $otherDriver = $this->user(Role::Driver);

        // A customer is not a driver
        $this->actingAs($this->user(Role::Admin))->put("/admin/bookings/{$booking->code}", [
            'status' => 'Confirmed', 'driver_id' => $booking->user_id,
        ])->assertSessionHasErrors('driver_id');

        $this->actingAs($this->user(Role::Admin))->put("/admin/bookings/{$booking->code}", [
            'status' => 'Confirmed', 'driver_id' => $driver->id, 'car_plate' => '35 OO 777',
        ])->assertSessionHasNoErrors();
        $this->assertSame($driver->id, $booking->fresh()->driver_id);

        $this->actingAs($otherDriver)->post("/driver/trips/{$booking->code}/status", ['status' => 'InProgress'])->assertForbidden();
        // Can not jump straight to Completed
        $this->actingAs($driver)->post("/driver/trips/{$booking->code}/status", ['status' => 'Completed'])->assertStatus(422);

        $this->actingAs($driver)->post("/driver/trips/{$booking->code}/status", ['status' => 'InProgress'])->assertRedirect('/driver');
        $this->actingAs($driver)->post("/driver/trips/{$booking->code}/status", ['status' => 'Completed'])->assertRedirect('/driver');
        $this->assertSame(BookingStatus::Completed, $booking->fresh()->status);
    }
}
