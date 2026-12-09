<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TranslatedInput;
use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    use TranslatedInput;

    public function index(): View
    {
        return $this->page('admin.vehicles.index');
    }

    public function create(): View
    {
        return $this->page('admin.vehicles.form', ['vehicle' => new Vehicle([
            'active' => true, 'icon' => 'sedan', 'passengers' => 3, 'luggage' => 3, 'factor' => 1,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Vehicle::create($this->data($request) + ['sort' => (int) Vehicle::max('sort') + 1]);

        return redirect()->route('admin.vehicles.index')->with('status', 'demoSaved');
    }

    public function edit(Vehicle $vehicle): View
    {
        return $this->page('admin.vehicles.form', ['vehicle' => $vehicle]);
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($this->data($request));

        return redirect()->route('admin.vehicles.index')->with('status', 'demoSaved');
    }

    private function data(Request $request): array
    {
        $data = $request->validate($this->translatedRules() + $this->translatedRules('desc', false) + [
            'icon' => ['required', Rule::in(Vehicle::ICONS)],
            'passengers' => ['required', 'integer', 'between:1,60'],
            'luggage' => ['required', 'integer', 'between:0,60'],
            'factor' => ['required', 'numeric', 'between:0.1,20'],
        ]);

        return [
            'name' => $this->translated($data),
            'description' => $this->translated($data, 'desc'),
            'icon' => $data['icon'],
            'passengers' => $data['passengers'],
            'luggage' => $data['luggage'],
            'factor' => $data['factor'],
            'active' => $request->boolean('active'),
        ];
    }
}
