<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /** The 3-step form. Guests see steps 1–2; step 3 asks them to log in (see booking.js) */
    public function create(): View
    {
        return $this->page('bookings.create');
    }

    /** Back from login/sign-up: reopen the form on step 3 with what the guest had chosen */
    public function continue(Request $request): RedirectResponse
    {
        $fields = collect($request->query())->except(['step', '_token'])->all();

        return redirect()->to(route('booking.create').'?'.http_build_query($fields + ['step' => 3]));
    }

    public function store(Request $request, BookingService $bookings): RedirectResponse
    {
        $booking = $bookings->create($request->all(), $request->user());

        if ($booking->payment_method === 'Card') {
            // Straight to the online payment
            return redirect()->route('bookings.show', $booking)->with('autopay', true);
        }

        return redirect()->route('bookings.show', $booking)->with('status', 'bookingReceived');
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return $this->page('bookings.show', ['booking' => $booking], [], $booking, [
            'canCancel' => auth()->user()->can('cancel', $booking),
            'canPay' => auth()->user()->can('pay', $booking),
            'autopay' => (bool) session('autopay'),
        ]);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $booking->update(['status' => BookingStatus::Cancelled]);

        return redirect()->route('bookings.show', $booking)->with('status', 'bookingCancelledMsg');
    }
}
