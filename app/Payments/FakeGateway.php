<?php

namespace App\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

/**
 * Local test gateway: shows our own page with "Pay" and "Decline" buttons.
 * The routes for it are not registered in production.
 */
class FakeGateway implements PaymentGateway
{
    public function name(): string
    {
        return 'fake';
    }

    public function start(Payment $payment, string $returnUrl, string $lang): string
    {
        return route('payments.fake.show', $payment);
    }

    public function orderIdFromReturn(Request $request): ?int
    {
        return $request->integer('orderID') ?: null;
    }

    public function verify(Payment $payment, Request $request): PaymentResult
    {
        // The fake card page stores the outcome on the payment itself
        $outcome = $payment->response['fake_outcome'] ?? null;

        return new PaymentResult($outcome === 'paid', ['fake_outcome' => $outcome], 'FAKE-'.$payment->order_id);
    }
}
