<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();
        $notCancelled = fn () => Booking::where('status', '!=', BookingStatus::Cancelled);

        // Only today's and tomorrow's bookings go to the page; the numbers are counted here
        $bookings = $notCancelled()
            ->whereBetween('pickup_at', [$today, $today->copy()->addDays(2)])
            ->orderBy('pickup_at')->get();

        $stats = [
            'newCount' => Booking::where('status', BookingStatus::New)->count(),
            'monthRevenue' => (int) $notCancelled()
                ->whereBetween('pickup_at', [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()])
                ->sum('price'),
        ];

        return $this->page('admin.dashboard', [], $bookings, null, ['stats' => $stats]);
    }
}
