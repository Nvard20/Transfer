<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(): View
    {
        return $this->page('admin.hotels.index');
    }

    public function create(): View
    {
        return $this->page('admin.hotels.form', ['hotel' => new Hotel(['stars' => 3, 'zone_id' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Hotel::create($this->data($request));

        return redirect()->route('admin.hotels.index')->with('status', 'demoSaved');
    }

    public function edit(Hotel $hotel): View
    {
        return $this->page('admin.hotels.form', ['hotel' => $hotel]);
    }

    public function update(Request $request, Hotel $hotel): RedirectResponse
    {
        $hotel->update($this->data($request));

        return redirect()->route('admin.hotels.index')->with('status', 'demoSaved');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'zone_id' => ['required', 'integer', 'exists:zones,id'],
            'stars' => ['required', 'integer', 'between:1,5'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        return $data + ['is_partner' => $request->boolean('is_partner')];
    }
}
