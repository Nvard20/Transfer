<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    /** Customer presses "Pay by card": register the payment with the bank and go to its card page */
    public function start(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('pay', $booking);

        try {
            $url = $this->payments->start($booking, app()->getLocale());
        } catch (Throwable $e) {
            Log::error('Payment start failed', ['booking' => $booking->code, 'error' => $e->getMessage()]);

            return redirect()->route('bookings.show', $booking)->with('status', 'paymentStartFailed');
        }

        return redirect()->away($url);
    }

    /** The bank sends the customer back here */
    public function return(Request $request, string $gateway): RedirectResponse
    {
        $driver = $this->payments->gateway($gateway);
        $orderId = $driver->orderIdFromReturn($request);
        $payment = $orderId ? Payment::where('order_id', $orderId)->where('gateway', $gateway)->first() : null;

        abort_unless($payment, 404);

        try {
            $this->payments->complete($payment, $driver->verify($payment, $request));
        } catch (Throwable $e) {
            Log::error('Payment verify failed', ['order' => $orderId, 'error' => $e->getMessage()]);
        }

        $booking = $payment->booking()->first();
        $message = $booking->isPaid() ? 'paymentSuccess' : 'paymentFailed';

        return redirect()->route('bookings.show', $booking)->with('status', $message);
    }

    // ---------- Local test card page (routes exist only outside production) ----------

    public function fakeShow(Payment $payment): View
    {
        $this->authorizeFake($payment);

        return $this->page('payments.fake', ['payment' => $payment->load('booking')]);
    }

    public function fakeSubmit(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizeFake($payment);

        $outcome = $request->input('outcome') === 'paid' ? 'paid' : 'declined';
        $payment->update(['response' => array_merge($payment->response ?? [], ['fake_outcome' => $outcome])]);

        return redirect()->route('payments.return', ['gateway' => 'fake', 'orderID' => $payment->order_id]);
    }

    private function authorizeFake(Payment $payment): void
    {
        abort_unless($payment->gateway === 'fake' && $payment->status === 'pending', 404);
        abort_unless($payment->booking->user_id === auth()->id(), 403);
    }
}
