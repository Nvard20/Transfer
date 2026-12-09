<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\FrontendData;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Renders a page and gives its scripts window.ServerData.
     *
     * @param  iterable<Booking>  $bookings  only bookings the current user may see
     */
    protected function page(string $view, array $data = [], iterable $bookings = [], ?Booking $booking = null, array $extra = []): View
    {
        $serverData = app(FrontendData::class)->build(auth()->user(), $bookings, $booking, $extra);

        return view($view, $data + ['serverData' => $serverData]);
    }
}
