<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Tour;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Zone;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Creates a booking from the booking form (field names as in booking.js: Direction, AirportId, ...).
 * Nothing about the price is taken from the browser: it is calculated here.
 */
class BookingService
{
    public function __construct(private PricingService $pricing) {}

    /**
     * @param  Hotel|null  $fixedHotel  partner bookings: the partner's own hotel, no "Route" mode
     */
    public function create(array $input, User $user, string $source = 'Website', ?Hotel $fixedHotel = null): Booking
    {
        if ($fixedHotel) {
            $input['HotelId'] = (string) $fixedHotel->id;
        }

        $data = $this->validate($input, (bool) $fixedHotel);
        $direction = $data['Direction'];
        $vehicle = Vehicle::where('active', true)->findOrFail($data['VehicleTypeId']);
        $isTour = $direction === 'Tour';
        $isRoute = $direction === 'Route';
        $luggage = $isTour ? 0 : (int) ($data['Luggage'] ?? 0);

        if ($data['Passengers'] > $vehicle->passengers || $luggage > $vehicle->luggage) {
            throw ValidationException::withMessages(['VehicleTypeId' => __('validation.vehicle_too_small')]);
        }

        $booking = new Booking([
            'code' => Booking::newCode(),
            'user_id' => $user->id,
            'direction' => $direction,
            'vehicle_id' => $vehicle->id,
            'pickup_at' => Carbon::parse($data['Date'].' '.$data['Time']),
            'passengers' => (int) $data['Passengers'],
            'luggage' => $luggage,
            'customer_name' => $data['CustomerName'],
            'email' => $data['Email'],
            'phone' => $data['Phone'],
            'comment' => $data['Comment'] ?? null,
            'payment_method' => $data['PaymentMethod'],
            'payment_status' => PaymentStatus::Unpaid,
            'status' => BookingStatus::New,
            'source' => $source,
        ]);

        if ($isRoute) {
            $from = [(float) $data['FromLat'], (float) $data['FromLng']];
            $to = [(float) $data['ToLat'], (float) $data['ToLng']];
            $km = $this->pricing->routeKm($from[0], $from[1], $to[0], $to[1], isset($data['DistanceKm']) ? (float) $data['DistanceKm'] : null);
            $booking->fill([
                'address' => $data['FromAddress'] ?? null,
                'lat' => $from[0],
                'lng' => $from[1],
                'to_address' => $data['ToAddress'] ?? null,
                'to_lat' => $to[0],
                'to_lng' => $to[1],
                'distance_km' => $km,
                'zone_id' => $this->pricing->zoneByPoint($from[0], $from[1])?->id,
                'price' => $this->pricing->routePrice($km, $vehicle->id),
            ]);
        } else {
            $place = $this->place($data);
            $booking->fill($place);
            if ($isTour) {
                $booking->tour_id = (int) $data['TourId'];
                $booking->price = $this->pricing->tourPrice($booking->tour_id, $vehicle->id);
            } else {
                $booking->airport_id = (int) $data['AirportId'];
                $booking->flight_number = $data['FlightNumber'] ?? null;
                $booking->price = $this->pricing->airportPrice($booking->airport_id, $place['zone_id'], $vehicle->id);
            }
        }

        if ($booking->price <= 0) {
            throw ValidationException::withMessages(['VehicleTypeId' => __('validation.no_price')]);
        }

        $booking->save();

        return $booking;
    }

    /** Hotel, typed address with a zone, or a point on the map (its zone is found here, not trusted) */
    private function place(array $data): array
    {
        $hotelId = (string) $data['HotelId'];

        if ($hotelId === 'map') {
            $lat = (float) $data['Lat'];
            $lng = (float) $data['Lng'];

            return [
                'hotel_id' => null, 'address' => $data['Address'], 'lat' => $lat, 'lng' => $lng,
                'zone_id' => $this->pricing->zoneByPoint($lat, $lng)?->id,
            ];
        }

        if ($hotelId === '0') {
            return ['hotel_id' => null, 'address' => $data['Address'], 'zone_id' => (int) $data['ZoneId']];
        }

        $hotel = Hotel::findOrFail((int) $hotelId);

        return ['hotel_id' => $hotel->id, 'address' => null, 'zone_id' => $hotel->zone_id];
    }

    private function validate(array $input, bool $partner): array
    {
        $directions = $partner ? ['Arrival', 'Departure', 'Tour'] : Booking::DIRECTIONS;
        $airport = 'in:Arrival,Departure';
        $notRoute = 'in:Arrival,Departure,Tour';
        $activeId = fn (string $model) => Rule::exists((new $model)->getTable(), 'id')->where('active', true);

        $validator = Validator::make($input, [
            'Direction' => ['required', Rule::in($directions)],
            'AirportId' => ['exclude_unless:Direction,Arrival,Departure', 'required', 'integer', $activeId(Airport::class)],
            'TourId' => ['exclude_unless:Direction,Tour', 'required', 'integer', $activeId(Tour::class)],
            'HotelId' => ['exclude_if:Direction,Route', 'required', function ($attr, $value, $fail) {
                if (! in_array((string) $value, ['0', 'map'], true) && ! Hotel::whereKey((int) $value)->exists()) {
                    $fail(__('validation.exists', ['attribute' => $attr]));
                }
            }],
            'Address' => ['exclude_if:Direction,Route', 'required_if:HotelId,0,map', 'nullable', 'string', 'max:255'],
            'ZoneId' => ['exclude_if:Direction,Route', 'required_if:HotelId,0', 'nullable', 'integer', $activeId(Zone::class)],
            'Lat' => ['exclude_if:Direction,Route', 'required_if:HotelId,map', 'nullable', 'numeric', 'between:-90,90'],
            'Lng' => ['exclude_if:Direction,Route', 'required_if:HotelId,map', 'nullable', 'numeric', 'between:-180,180'],
            'FromLat' => ['exclude_unless:Direction,Route', 'required', 'numeric', 'between:-90,90'],
            'FromLng' => ['exclude_unless:Direction,Route', 'required', 'numeric', 'between:-180,180'],
            'ToLat' => ['exclude_unless:Direction,Route', 'required', 'numeric', 'between:-90,90'],
            'ToLng' => ['exclude_unless:Direction,Route', 'required', 'numeric', 'between:-180,180'],
            'FromAddress' => ['exclude_unless:Direction,Route', 'nullable', 'string', 'max:255'],
            'ToAddress' => ['exclude_unless:Direction,Route', 'nullable', 'string', 'max:255'],
            'DistanceKm' => ['exclude_unless:Direction,Route', 'nullable', 'numeric', 'min:0', 'max:2000'],
            'Date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'Time' => ['required', 'date_format:H:i'],
            'FlightNumber' => ['exclude_unless:Direction,Arrival,Departure', 'nullable', 'string', 'max:20'],
            'Passengers' => ['required', 'integer', 'between:1,18'],
            'Luggage' => ['exclude_if:Direction,Tour', 'required', 'integer', 'between:0,18'],
            'VehicleTypeId' => ['required', 'integer', $activeId(Vehicle::class)],
            'CustomerName' => ['required', 'string', 'max:255'],
            'Phone' => ['required', 'string', 'max:40'],
            'Email' => ['required', 'email', 'max:255'],
            'Comment' => ['nullable', 'string', 'max:2000'],
            'PaymentMethod' => ['required', Rule::in(Booking::PAYMENT_METHODS)],
            'Terms' => ['accepted'],
        ]);

        $validator->after(function ($v) use ($input) {
            $date = $input['Date'] ?? null;
            $time = $input['Time'] ?? null;
            if (! $v->errors()->hasAny(['Date', 'Time']) && $date && $time && Carbon::parse("$date $time")->isPast()) {
                $v->errors()->add('Time', __('validation.pickup_in_past'));
            }
        });

        return $validator->validate();
    }
}
