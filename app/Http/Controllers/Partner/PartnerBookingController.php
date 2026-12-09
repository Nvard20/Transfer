<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** A partner hotel books transfers for its guests. It sees only its own hotel's partner bookings. */
class PartnerBookingController extends Controller
{
    private function hotel(Request $request)
    {
        $hotel = $request->user()->hotel;
        abort_unless($hotel, 403, 'This partner account has no hotel. Ask the administrator to set it.');

        return $hotel;
    }

    public function index(Request $request): View
    {
        $hotel = $this->hotel($request);
        $bookings = Booking::where('hotel_id', $hotel->id)->where('source', 'Partner')->orderByDesc('pickup_at')->get();

        return $this->page('partner.index', [], $bookings);
    }

    public function create(Request $request): View
    {
        $this->hotel($request);

        return $this->page('partner.create');
    }

    public function store(Request $request, BookingService $bookings): RedirectResponse
    {
        $booking = $bookings->create($request->all(), $request->user(), 'Partner', $this->hotel($request));

        return redirect()->route('partner.bookings.show', $booking)->with('status', 'bookingReceived');
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return $this->page('partner.show', [], [], $booking);
    }
}
