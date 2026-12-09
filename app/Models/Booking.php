<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Booking extends Model
{
    public const DIRECTIONS = ['Arrival', 'Departure', 'Route', 'Tour'];

    public const PAYMENT_METHODS = ['Cash', 'Card'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'pickup_at' => 'datetime',
            'lat' => 'float',
            'lng' => 'float',
            'to_lat' => 'float',
            'to_lng' => 'float',
            'distance_km' => 'float',
            'passengers' => 'integer',
            'luggage' => 'integer',
            'price' => 'integer',
            'status' => BookingStatus::class,
            'payment_status' => PaymentStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public static function newCode(): string
    {
        do {
            $code = 'TRF-'.strtoupper(Str::random(6));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    /** Card booking that still waits for the online payment */
    public function awaitsPayment(): bool
    {
        return $this->payment_method === 'Card'
            && ! $this->isPaid()
            && $this->status !== BookingStatus::Cancelled;
    }

    /** Shape used by the frontend JS (same field names as the old mock data) */
    public function toFrontend(bool $staff = false): array
    {
        $data = [
            'code' => $this->code,
            'direction' => $this->direction,
            'tourId' => $this->tour_id,
            'airportId' => $this->airport_id,
            'hotelId' => $this->hotel_id,
            'hotelName' => $this->hotel?->name ?? '',
            'address' => $this->hotel?->address ?? ($this->address ?? ''),
            'lat' => $this->lat,
            'lng' => $this->lng,
            'toAddress' => $this->to_address ?? '',
            'toLat' => $this->to_lat,
            'toLng' => $this->to_lng,
            'distanceKm' => $this->distance_km,
            'zoneId' => $this->zone_id,
            'pickupTime' => $this->pickup_at->format('Y-m-d\TH:i:s'),
            'flightNumber' => $this->flight_number ?? '',
            'passengers' => $this->passengers,
            'luggage' => $this->luggage,
            'vehicleId' => $this->vehicle_id,
            'price' => $this->price,
            'customerName' => $this->customer_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'comment' => $this->comment ?? '',
            'payment' => $this->payment_method,
            'paymentStatus' => $this->payment_status->value,
            'status' => $this->status->value,
            'source' => $this->source,
            'createdAt' => $this->created_at?->format('Y-m-d\TH:i:s'),
            'driverName' => $this->driver?->name ?? '',
            'carPlate' => $this->car_plate ?? '',
        ];

        if ($staff) {
            $data['driverId'] = $this->driver_id;
            $data['internalNote'] = $this->internal_note ?? '';
        }

        return $data;
    }
}
