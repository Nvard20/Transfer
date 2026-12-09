<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\Hotel;
use App\Models\Setting;
use App\Models\Tariff;
use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\Vehicle;
use App\Models\Zone;
use Illuminate\Database\Seeder;

/** The same data the static site had in assets/js/data.js */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $airports = [
            ['code' => 'EVN', 'name' => ['hy' => 'Զվարթնոց', 'en' => 'Zvartnots', 'ru' => 'Звартноц']],
            ['code' => 'LWN', 'name' => ['hy' => 'Շիրակ', 'en' => 'Shirak', 'ru' => 'Ширак']],
        ];
        foreach ($airports as $a) {
            Airport::create($a);
        }

        $zones = [
            [['hy' => 'Երևան, կենտրոն', 'en' => 'Yerevan, center', 'ru' => 'Ереван, центр'], 40.1811, 44.5136, 2.5],
            [['hy' => 'Երևան, ծայրամասեր', 'en' => 'Yerevan, outskirts', 'ru' => 'Ереван, окраины'], 40.1811, 44.5136, 15],
            [['hy' => 'Ծաղկաձոր', 'en' => 'Tsaghkadzor', 'ru' => 'Цахкадзор'], 40.5326, 44.7206, 6],
            [['hy' => 'Սևան', 'en' => 'Sevan', 'ru' => 'Севан'], 40.5560, 45.0030, 25],
            [['hy' => 'Դիլիջան', 'en' => 'Dilijan', 'ru' => 'Дилижан'], 40.7406, 44.8636, 10],
            [['hy' => 'Գյումրի', 'en' => 'Gyumri', 'ru' => 'Гюмри'], 40.7894, 43.8475, 12],
        ];
        // Zone number in the lists below (1–6) → real id
        $zoneIds = [];
        foreach ($zones as $i => [$name, $lat, $lng, $radius]) {
            $zoneIds[$i + 1] = Zone::create(['name' => $name, 'lat' => $lat, 'lng' => $lng, 'radius_km' => $radius, 'sort' => $i])->id;
        }

        $vehicles = [
            ['sedan', ['hy' => 'Սեդան', 'en' => 'Sedan', 'ru' => 'Седан'],
                ['hy' => 'Հարմարավետ մեքենա 1–3 ուղևորի համար', 'en' => 'Comfortable car for 1–3 passengers', 'ru' => 'Комфортный автомобиль для 1–3 пассажиров'], 3, 1],
            ['minivan', ['hy' => 'Մինիվեն', 'en' => 'Minivan', 'ru' => 'Минивэн'],
                ['hy' => 'Ընտանիքների և փոքր խմբերի համար', 'en' => 'For families and small groups', 'ru' => 'Для семей и небольших групп'], 7, 1.6],
            ['bus', ['hy' => 'Միկրոավտոբուս', 'en' => 'Minibus', 'ru' => 'Микроавтобус'],
                ['hy' => 'Խմբերի և մեծ ուղեբեռի համար', 'en' => 'For groups and lots of luggage', 'ru' => 'Для групп и большого багажа'], 18, 3],
        ];
        foreach ($vehicles as $i => [$icon, $name, $desc, $pax, $factor]) {
            Vehicle::create([
                'icon' => $icon, 'name' => $name, 'description' => $desc,
                'passengers' => $pax, 'luggage' => $pax, 'factor' => $factor, 'sort' => $i,
            ]);
        }

        $hotels = [
            ['Republic Square Suites', 1, 'Amiryan 4, Yerevan', 5, true],
            ['Cascade Boutique Hotel', 1, 'Tamanyan 12, Yerevan', 4, true],
            ['Kentron Plaza', 1, 'Abovyan 30, Yerevan', 4, false],
            ['Ararat View Hotel', 2, 'Davtashen 3rd district 8, Yerevan', 3, false],
            ['Tsaghkadzor Pines Resort', 3, 'Orbeli 21, Tsaghkadzor', 4, true],
            ['Sevan Shore Hotel', 4, 'Sevan peninsula, Sevan', 4, false],
            ['Dilijan Forest Lodge', 5, 'Getapnya 15, Dilijan', 4, false],
            ['Gyumri Old Town Inn', 6, 'Rustaveli 40, Gyumri', 3, true],
        ];
        foreach ($hotels as $i => [$name, $zoneNo, $address, $stars, $partner]) {
            Hotel::create([
                'name' => $name, 'zone_id' => $zoneIds[$zoneNo], 'address' => $address, 'stars' => $stars, 'is_partner' => $partner,
                'phone' => '+374 10 '.(500000 + ($i + 1) * 1111),
                'email' => 'info@'.strtolower(str_replace(' ', '', $name)).'.example',
            ]);
        }

        $tours = [
            [['hy' => 'Գառնի և Գեղարդ', 'en' => 'Garni & Geghard', 'ru' => 'Гарни и Гегард'], 25000],
            [['hy' => 'Խոր Վիրապ', 'en' => 'Khor Virap', 'ru' => 'Хор Вирап'], 22000],
            [['hy' => 'Էջմիածին', 'en' => 'Etchmiadzin', 'ru' => 'Эчмиадзин'], 15000],
            [['hy' => 'Սևանավանք', 'en' => 'Sevanavank', 'ru' => 'Севанаванк'], 28000],
            [['hy' => 'Դիլիջան և Հաղարծին', 'en' => 'Dilijan & Haghartsin', 'ru' => 'Дилижан и Агарцин'], 40000],
            [['hy' => 'Տաթև', 'en' => 'Tatev', 'ru' => 'Татев'], 70000],
        ];

        $round500 = fn (float $amd) => (int) (round($amd / 500) * 500);

        foreach ($tours as $i => [$name, $base]) {
            $tour = Tour::create(['name' => $name, 'sort' => $i]);
            foreach (Vehicle::all() as $v) {
                TourPrice::create(['tour_id' => $tour->id, 'vehicle_id' => $v->id, 'price' => $round500($base * $v->factor)]);
            }
        }

        // Base price per airport and zone (AMD) × vehicle factor
        $basePrices = [
            'EVN' => [6000, 8000, 22000, 25000, 35000, 50000],
            'LWN' => [50000, 52000, 60000, 62000, 55000, 5000],
        ];
        foreach (Airport::all() as $a) {
            foreach ($zoneIds as $zoneNo => $zoneId) {
                foreach (Vehicle::all() as $v) {
                    Tariff::create([
                        'airport_id' => $a->id, 'zone_id' => $zoneId, 'vehicle_id' => $v->id,
                        'price' => $round500($basePrices[$a->code][$zoneNo - 1] * $v->factor),
                    ]);
                }
            }
        }

        Setting::updateOrCreate(['key' => 'route_tariff'], ['value' => Setting::ROUTE_TARIFF_DEFAULTS]);
    }
}
