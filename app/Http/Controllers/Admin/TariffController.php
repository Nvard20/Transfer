<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Tariff;
use App\Models\TourPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * One price per cell: airport + zone + car, or tour + car.
 * A price of 0 removes it (that trip then cannot be booked).
 */
class TariffController extends Controller
{
    public function index(): View
    {
        return $this->page('admin.tariffs.index');
    }

    public function edit(Request $request): View
    {
        $isTour = $request->filled('tour');
        $data = $request->validate([
            'tour' => ['nullable', 'integer', 'exists:tours,id'],
            'airport' => ['nullable', 'integer', 'exists:airports,id'],
            'zone' => ['nullable', 'integer', 'exists:zones,id'],
            'vehicle' => ['nullable', 'integer', 'exists:vehicles,id'],
        ]);

        $price = 0;
        if ($isTour && ! empty($data['vehicle'])) {
            $price = (int) TourPrice::where(['tour_id' => $data['tour'], 'vehicle_id' => $data['vehicle']])->value('price');
        } elseif (! $isTour && ! empty($data['zone']) && ! empty($data['vehicle'])) {
            $price = (int) Tariff::where([
                'airport_id' => $data['airport'] ?? Airport::min('id'), 'zone_id' => $data['zone'], 'vehicle_id' => $data['vehicle'],
            ])->value('price');
        }

        return $this->page('admin.tariffs.form', [
            'isTour' => $isTour,
            'selected' => $data + ['airport' => Airport::min('id')],
            'price' => $price,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $isTour = $request->filled('tour_id');
        $data = $request->validate([
            'tour_id' => ['nullable', 'integer', 'exists:tours,id'],
            'airport_id' => [$isTour ? 'nullable' : 'required', 'integer', 'exists:airports,id'],
            'zone_id' => [$isTour ? 'nullable' : 'required', 'integer', 'exists:zones,id'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        if ($isTour) {
            $keys = ['tour_id' => $data['tour_id'], 'vehicle_id' => $data['vehicle_id']];
            $data['price'] > 0
                ? TourPrice::updateOrCreate($keys, ['price' => $data['price']])
                : TourPrice::where($keys)->delete();

            return redirect()->route('admin.tariffs.index', ['airport' => 'tours'])->with('status', 'demoSaved');
        }

        $keys = ['airport_id' => $data['airport_id'], 'zone_id' => $data['zone_id'], 'vehicle_id' => $data['vehicle_id']];
        $data['price'] > 0
            ? Tariff::updateOrCreate($keys, ['price' => $data['price']])
            : Tariff::where($keys)->delete();

        return redirect()->route('admin.tariffs.index', ['airport' => $data['airport_id']])->with('status', 'demoSaved');
    }
}
