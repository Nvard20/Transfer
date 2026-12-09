<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Tour;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\PricingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Local-only demo data: one user per role (except super admin) and sample bookings.
 * All demo users have the password "password".
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $make = function (string $name, string $email, Role $role, ?int $hotelId = null): User {
            $user = new User(['name' => $name, 'email' => $email, 'password' => 'password', 'phone' => '+374 91 000000']);
            $user->forceFill(['role' => $role, 'hotel_id' => $hotelId, 'email_verified_at' => now()])->save();

            return $user;
        };

        $make('Dispatcher', 'admin@arev.test', Role::Admin);
        $drivers = [
            $make('Aram Driver', 'driver@arev.test', Role::Driver),
            $make('Karen Driver', 'driver2@arev.test', Role::Driver),
        ];
        $make('Republic Square Suites', 'partner@arev.test', Role::Partner, 1);
        $customer = $make('Anna Petrosyan', 'customer@arev.test', Role::Customer);

        $pricing = app(PricingService::class);
        $names = ['Anna Petrosyan', 'John Smith', 'Maria Ivanova', 'Lukas Becker', 'Sofia Rossi', 'Armen Hakobyan', 'Emily Clark', 'Davit Sargsyan'];
        $flights = ['SU 1860', 'FZ 711', 'W6 4561', 'QR 2071', 'LO 731', 'A9 251', 'OS 641', 'TK 380'];
        $hotels = Hotel::all();
        $tours = Tour::all();
        mt_srand(7);

        for ($i = 0; $i < 28; $i++) {
            $hotel = $hotels[mt_rand(0, $hotels->count() - 1)];
            $pax = mt_rand(1, 8);
            $vehicle = Vehicle::where('passengers', '>=', $pax)->orderBy('passengers')->first();
            $direction = $i % 5 === 2 ? 'Tour' : ($i % 3 === 0 ? 'Departure' : 'Arrival');
            $tour = $direction === 'Tour' ? $tours[$i % $tours->count()] : null;
            $airportId = $hotel->zone_id === 6 && mt_rand(0, 1) ? 2 : 1;
            $dayOffset = ($i % 10) - 4;
            $pickup = Carbon::today()->addDays($dayOffset)->setTime(mt_rand(0, 23), mt_rand(0, 3) * 15);
            $status = $dayOffset < 0
                ? ($i % 7 === 0 ? BookingStatus::Cancelled : BookingStatus::Completed)
                : [BookingStatus::New, BookingStatus::Confirmed, BookingStatus::Confirmed, BookingStatus::InProgress][mt_rand(0, 3)];
            $partner = $hotel->is_partner && $i % 2 === 0;
            $card = mt_rand(0, 1) === 1;
            $name = $names[$i % count($names)];

            $booking = new Booking([
                'code' => 'TRF-'.(1001 + $i),
                'user_id' => $name === 'Anna Petrosyan' ? $customer->id : null,
                'direction' => $direction,
                'airport_id' => $airportId,
                'tour_id' => $tour?->id,
                'hotel_id' => $hotel->id,
                'zone_id' => $hotel->zone_id,
                'vehicle_id' => $vehicle->id,
                'pickup_at' => $pickup,
                'flight_number' => $tour ? null : $flights[mt_rand(0, 7)],
                'passengers' => $pax,
                'luggage' => $tour ? 0 : $pax,
                'price' => $tour ? $pricing->tourPrice($tour->id, $vehicle->id) : $pricing->airportPrice($airportId, $hotel->zone_id, $vehicle->id),
                'customer_name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)).'@mail.example',
                'phone' => '+374 9'.mt_rand(1, 8).' '.mt_rand(100000, 999999),
                'payment_method' => $card ? 'Card' : 'Cash',
                'payment_status' => $card && $status !== BookingStatus::New ? PaymentStatus::Paid : PaymentStatus::Unpaid,
                'status' => $status,
                'source' => $partner ? 'Partner' : 'Website',
                'driver_id' => $status !== BookingStatus::New && $status !== BookingStatus::Cancelled ? $drivers[$i % 2]->id : null,
            ]);
            $booking->created_at = $pickup->copy()->subDays(mt_rand(1, 19));
            $booking->save();
        }
    }
}
