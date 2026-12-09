<?php

namespace App\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /** Short name stored in payments.gateway and used in the return URL */
    public function name(): string;

    /** Registers the payment with the bank and returns the URL of the card page */
    public function start(Payment $payment, string $returnUrl, string $lang): string;

    /** Our order number from the request the bank sends the customer back with */
    public function orderIdFromReturn(Request $request): ?int;

    /**
     * Asks the bank (server to server) whether the payment went through.
     * Never trust the browser's return parameters alone.
     */
    public function verify(Payment $payment, Request $request): PaymentResult;
}
