<?php

namespace Tests\Unit;

use App\Services\PricingService;
use PHPUnit\Framework\TestCase;

class DistanceTest extends TestCase
{
    public function test_distance_between_yerevan_and_gyumri_is_about_90_km(): void
    {
        $km = PricingService::distanceKm(40.1811, 44.5136, 40.7894, 43.8475);

        $this->assertEqualsWithDelta(88.5, $km, 2);
    }

    public function test_distance_to_the_same_point_is_zero(): void
    {
        $this->assertSame(0.0, PricingService::distanceKm(40.18, 44.51, 40.18, 44.51));
    }
}
