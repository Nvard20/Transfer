<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(BookingStatus::class)],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Booking::query()->with(['hotel', 'driver'])->orderBy('pickup_at');
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['from'])) {
            $query->where('pickup_at', '>=', $filters['from'].' 00:00:00');
        }
        if (! empty($filters['to'])) {
            $query->where('pickup_at', '<=', $filters['to'].' 23:59:59');
        }
        if (! empty($filters['q'])) {
            $q = '%'.str_replace(['%', '_'], ['\%', '\_'], $filters['q']).'%';
            $query->where(fn ($w) => $w->where('code', 'like', $q)
                ->orWhere('customer_name', 'like', $q)
                ->orWhere('address', 'like', $q)
                ->orWhereHas('hotel', fn ($h) => $h->where('name', 'like', $q)));
        }

        return $this->page('admin.bookings.index', [], $query->limit(500)->get());
    }

    public function show(Booking $booking): View
    {
        $this->authorize('update', $booking);

        return $this->page('admin.bookings.show', ['booking' => $booking->load('payments')], [], $booking);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('update', $booking);

        $data = $request->validate([
            'status' => ['required', Rule::enum(BookingStatus::class)],
            'driver_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', Role::Driver->value)],
            'car_plate' => ['nullable', 'string', 'max:20'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking->update($data);

        return redirect()->route('admin.bookings.show', $booking)->with('status', 'demoSaved');
    }
}
