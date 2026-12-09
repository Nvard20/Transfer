<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TranslatedInput;
use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Tours' names. Their prices per car are edited on the Tariffs page (Tours tab). */
class TourController extends Controller
{
    use TranslatedInput;

    public function index(): View
    {
        return $this->page('admin.tours.index');
    }

    public function create(): View
    {
        return $this->page('admin.tours.form', ['tour' => new Tour(['active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tour = Tour::create($this->data($request) + ['sort' => (int) Tour::max('sort') + 1]);

        return redirect()->route('admin.tariffs.index', ['airport' => 'tours'])->with('status', 'tourAddedSetPrices');
    }

    public function edit(Tour $tour): View
    {
        return $this->page('admin.tours.form', ['tour' => $tour]);
    }

    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $tour->update($this->data($request));

        return redirect()->route('admin.tours.index')->with('status', 'demoSaved');
    }

    private function data(Request $request): array
    {
        $data = $request->validate($this->translatedRules());

        return ['name' => $this->translated($data), 'active' => $request->boolean('active')];
    }
}
