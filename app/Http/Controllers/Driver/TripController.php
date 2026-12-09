<?php

namespace App\Http\Controllers\Driver;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** A driver sees only the trips assigned to them and moves them: Confirmed → InProgress → Completed */
class TripController extends Controller
{
    public function index(Request $request): View
    {
        $trips = $request->user()->trips()
            ->whereIn('status', [BookingStatus::New, BookingStatus::Confirmed, BookingStatus::InProgress])
            ->orderBy('pickup_at')->get();
        $done = $request->user()->trips()
            ->whereIn('status', [BookingStatus::Completed, BookingStatus::Cancelled])
            ->orderByDesc('pickup_at')->limit(30)->get();

        return $this->page('driver.index', [], $trips->concat($done));
    }

    public function status(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('drive', $booking);

        $data = $request->validate([
            'status' => ['required', Rule::in([BookingStatus::InProgress->value, BookingStatus::Completed->value])],
        ]);
        $next = BookingStatus::from($data['status']);

        $allowed = match ($next) {
            BookingStatus::InProgress => $booking->status->isOpen(),
            BookingStatus::Completed => $booking->status === BookingStatus::InProgress,
            default => false,
        };
        abort_unless($allowed, 422);

        $booking->update(['status' => $next]);

        return redirect()->route('driver.index')->with('status', 'demoSaved');
    }
}
