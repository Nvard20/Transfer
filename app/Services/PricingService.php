<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Tariff;
use App\Models\TourPrice;
use App\Models\Vehicle;
use App\Models\Zone;
use Illuminate\Support\Collection;

/**
 * Server-side copy of the price rules in public/assets/js/data.js.
 * The booking form shows prices from JS, but the saved price always comes from here.
 */
class PricingService
{
    private ?Collection $zones = null;

    public static function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $rad = M_PI / 180;
        $dLat = ($lat2 - $lat1) * $rad;
        $dLng = ($lng2 - $lng1) * $rad;
        $a = sin($dLat / 2) ** 2 + cos($lat1 * $rad) * cos($lat2 * $rad) * sin($dLng / 2) ** 2;

        return 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** Smallest zone that contains the point; outside all zones: the closest zone edge */
    public function zoneByPoint(float $lat, float $lng): ?Zone
    {
        $this->zones ??= Zone::where('active', true)->orderBy('id')->get();

        $best = null;
        $bestScore = INF;
        foreach ($this->zones as $z) {
            $d = self::distanceKm($lat, $lng, $z->lat, $z->lng);
            $score = $d <= $z->radius_km ? $z->radius_km - 1000 : $d - $z->radius_km;
            if ($score < $bestScore) {
                $best = $z;
                $bestScore = $score;
            }
        }

        return $best;
    }

    public function airportPrice(int $airportId, int $zoneId, int $vehicleId): int
    {
        return (int) (Tariff::where(['airport_id' => $airportId, 'zone_id' => $zoneId, 'vehicle_id' => $vehicleId])->value('price') ?? 0);
    }

    public function tourPrice(int $tourId, int $vehicleId): int
    {
        return (int) (TourPrice::where(['tour_id' => $tourId, 'vehicle_id' => $vehicleId])->value('price') ?? 0);
    }

    /**
     * Km used for the price, 1 decimal. The road distance from the map is used only when it is
     * plausible compared with the straight line; otherwise straight line × roadFactor.
     */
    public function routeKm(float $fromLat, float $fromLng, float $toLat, float $toLng, ?float $roadKm): float
    {
        $straight = self::distanceKm($fromLat, $fromLng, $toLat, $toLng);
        $road = (float) $roadKm;
        $km = $road > 0 && $road >= $straight * 0.95 && $road <= $straight * 5 + 2
            ? $road
            : $straight * Setting::routeTariff()['roadFactor'];

        return round($km, 1);
    }

    public function routePrice(float $km, int $vehicleId): int
    {
        $vehicle = Vehicle::find($vehicleId);
        if (! $vehicle || $km <= 0) {
            return 0;
        }
        $t = Setting::routeTariff();
        $amd = max($t['min'], $t['base'] + $km * $t['perKm']) * $vehicle->factor;

        return (int) (round($amd / 500) * 500);
    }
}
