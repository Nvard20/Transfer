<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TranslatedInput;
use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ZoneController extends Controller
{
    use TranslatedInput;

    public function index(): View
    {
        return $this->page('admin.zones.index');
    }

    public function create(): View
    {
        return $this->page('admin.zones.form', ['zone' => new Zone(['active' => true, 'radius_km' => 5, 'lat' => 40.1811, 'lng' => 44.5136])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Zone::create($this->data($request));

        return redirect()->route('admin.zones.index')->with('status', 'demoSaved');
    }

    public function edit(Zone $zone): View
    {
        return $this->page('admin.zones.form', ['zone' => $zone]);
    }

    public function update(Request $request, Zone $zone): RedirectResponse
    {
        $zone->update($this->data($request));

        return redirect()->route('admin.zones.index')->with('status', 'demoSaved');
    }

    private function data(Request $request): array
    {
        $data = $request->validate($this->translatedRules() + [
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'radius_km' => ['required', 'numeric', 'min:0.1', 'max:500'],
        ]);

        return [
            'name' => $this->translated($data),
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'radius_km' => $data['radius_km'],
            'active' => $request->boolean('active'),
        ];
    }
}
