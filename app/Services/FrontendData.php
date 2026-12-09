<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\Role;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Setting;
use App\Models\Tariff;
use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

/**
 * Builds window.ServerData for the page scripts (public/assets/js/data.js reads it).
 * Translated names go to "i18n" under keys like "db.zone.3", so the JS keeps using t(nameKey).
 */
class FrontendData
{
    private array $i18n = ['hy' => [], 'en' => [], 'ru' => []];

    private function key(string $type, int $id, string $field, array $values): string
    {
        $key = "db.$type.$id".($field === 'name' ? '' : ".$field");
        foreach ($this->i18n as $lang => $_) {
            $this->i18n[$lang][$key] = $values[$lang] ?? $values['en'] ?? '';
        }

        return $key;
    }

    /**
     * @param  iterable<Booking>|null  $bookings  bookings this user may see on this page
     */
    public function build(?User $user, iterable $bookings = [], ?Booking $booking = null, array $extra = []): array
    {
        // Staff pages list inactive items too; public pages only offer active ones
        $all = $user?->isStaff() ?? false;
        $active = fn ($q) => $all ? $q : $q->where('active', true);

        $airports = $active(Airport::query())->orderBy('id')->get()->map(fn (Airport $a) => [
            'id' => $a->id, 'code' => $a->code, 'nameKey' => $this->key('airport', $a->id, 'name', $a->name),
        ]);

        $zones = $active(Zone::query())->orderBy('sort')->orderBy('id')->get()->map(fn (Zone $z) => [
            'id' => $z->id, 'nameKey' => $this->key('zone', $z->id, 'name', $z->name), 'active' => $z->active,
            'lat' => $z->lat, 'lng' => $z->lng, 'radius' => $z->radius_km,
        ]);

        $vehicles = $active(Vehicle::query())->orderBy('sort')->orderBy('id')->get()->map(fn (Vehicle $v) => [
            'id' => $v->id,
            'nameKey' => $this->key('vehicle', $v->id, 'name', $v->name),
            'descKey' => $this->key('vehicle', $v->id, 'desc', $v->description),
            'icon' => $v->icon, 'passengers' => $v->passengers, 'luggage' => $v->luggage,
            'factor' => $v->factor, 'active' => $v->active,
        ]);

        $tours = $active(Tour::query())->orderBy('sort')->orderBy('id')->get()->map(fn (Tour $t) => [
            'id' => $t->id, 'nameKey' => $this->key('tour', $t->id, 'name', $t->name), 'active' => $t->active,
        ]);

        $hotels = Hotel::orderBy('name')->get()->map(fn (Hotel $h) => [
            'id' => $h->id, 'name' => $h->name, 'zoneId' => $h->zone_id, 'address' => $h->address,
            'stars' => $h->stars, 'partner' => $h->is_partner, 'phone' => $h->phone ?? '', 'email' => $h->email ?? '',
        ]);

        $bookingList = $this->bookings($bookings, $all);
        $single = $booking?->loadMissing(['hotel', 'driver'])->toFrontend($all);

        // Names of bookings' items that are inactive now, so old bookings still show them
        foreach ([...$bookingList, ...($single ? [$single] : [])] as $b) {
            $this->ensureNamed('zone', $b['zoneId'], Zone::class);
            $this->ensureNamed('vehicle', $b['vehicleId'], Vehicle::class);
            $this->ensureNamed('tour', $b['tourId'], Tour::class);
            $this->ensureNamed('airport', $b['airportId'], Airport::class);
        }

        return array_merge([
            'airports' => $airports,
            'zones' => $zones,
            'vehicles' => $vehicles,
            'hotels' => $hotels,
            'tours' => $tours,
            'tariffs' => Tariff::all(['airport_id', 'zone_id', 'vehicle_id', 'price'])->map(fn ($t) => [
                'airportId' => $t->airport_id, 'zoneId' => $t->zone_id, 'vehicleId' => $t->vehicle_id, 'price' => $t->price,
            ]),
            'tourPrices' => TourPrice::all(['tour_id', 'vehicle_id', 'price'])->map(fn ($t) => [
                'tourId' => $t->tour_id, 'vehicleId' => $t->vehicle_id, 'price' => $t->price,
            ]),
            'routeTariff' => Setting::routeTariff(),
            'statuses' => BookingStatus::values(),
            'bookings' => $bookingList,
            'booking' => $single,
            'user' => $user ? [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'role' => $user->role->value,
                'hotelId' => $user->hotel_id,
                'home' => route($user->role->homeRoute()),
            ] : null,
            'drivers' => $all ? User::where('role', Role::Driver)->where('is_active', true)->orderBy('name')->get(['id', 'name']) : [],
            'i18n' => $this->i18n,
        ], $extra);
    }

    private function bookings(iterable $bookings, bool $staff): array
    {
        $list = new EloquentCollection($bookings instanceof Collection ? $bookings->all() : $bookings);
        $list->loadMissing(['hotel', 'driver']);

        return $list->map(fn (Booking $b) => $b->toFrontend($staff))->values()->all();
    }

    private function ensureNamed(string $type, ?int $id, string $model): void
    {
        if (! $id || isset($this->i18n['en']["db.$type.$id"])) {
            return;
        }
        $item = $model::find($id);
        if ($item) {
            $this->key($type, $id, 'name', $item->name);
            if ($type === 'vehicle') {
                $this->key($type, $id, 'desc', $item->description);
            }
        }
    }
}
