<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Catalog (airports, zones, cars, hotels, tours, prices) always.
     * Demo users and bookings only on a local machine.
     * The super admin is never seeded: create it by hand in the database.
     */
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
