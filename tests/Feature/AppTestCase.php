<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

/**
 * Feature tests with the real catalog (zones, cars, prices) loaded.
 * Tables are emptied between tests (MySQL then starts ids from 1 again, so ids like HotelId 1 are stable).
 */
abstract class AppTestCase extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    protected function user(Role $role, ?int $hotelId = null): User
    {
        return User::factory()->role($role, $hotelId)->create();
    }

    /** A valid booking form (same field names as booking.js) */
    protected function bookingForm(array $overrides = []): array
    {
        return array_merge([
            'Direction' => 'Arrival',
            'AirportId' => 1,
            'HotelId' => '1',
            'Date' => now()->addDays(3)->format('Y-m-d'),
            'Time' => '14:00',
            'FlightNumber' => 'SU 1860',
            'Passengers' => 2,
            'Luggage' => 2,
            'VehicleTypeId' => 1,
            'CustomerName' => 'Anna Petrosyan',
            'Phone' => '+374 91 000000',
            'Email' => 'anna@mail.example',
            'PaymentMethod' => 'Cash',
            'Terms' => '1',
        ], $overrides);
    }
}
