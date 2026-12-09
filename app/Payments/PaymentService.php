<?php

namespace App\Payments;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentService
{
    public function gateway(?string $name = null): PaymentGateway
    {
        $name ??= config('payment.gateway');

        return match ($name) {
            'ameria' => app(AmeriaGateway::class),
            'fake' => app()->isProduction()
                ? throw new InvalidArgumentException('The fake payment gateway is disabled in production.')
                : app(FakeGateway::class),
            default => throw new InvalidArgumentException("Unknown payment gateway [$name]."),
        };
    }

    /** New payment attempt for a card booking; returns the bank page URL */
    public function start(Booking $booking, string $lang): string
    {
        $gateway = $this->gateway();

        $payment = DB::transaction(function () use ($booking, $gateway) {
            $next = max(
                (int) Payment::lockForUpdate()->max('order_id') + 1,
                (int) config('payment.ameria.order_id_start'),
            );

            return $booking->payments()->create([
                'gateway' => $gateway->name(),
                'order_id' => $next,
                'amount' => $booking->price,
                'status' => 'pending',
            ]);
        });

        $booking->update(['payment_status' => PaymentStatus::Pending]);

        return $gateway->start($payment, route('payments.return', $gateway->name()), $lang);
    }

    /** Called when the customer comes back from the bank. Safe to call more than once. */
    public function complete(Payment $payment, PaymentResult $result): void
    {
        DB::transaction(function () use ($payment, $result) {
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($payment->status === 'paid') {
                return;
            }

            $payment->update([
                'status' => $result->paid ? 'paid' : 'failed',
                'gateway_payment_id' => $result->gatewayPaymentId ?? $payment->gateway_payment_id,
                'response' => array_merge($payment->response ?? [], ['verify' => $result->raw]),
            ]);

            $booking = $payment->booking()->lockForUpdate()->first();
            if ($result->paid) {
                $booking->payment_status = PaymentStatus::Paid;
                if ($booking->status === BookingStatus::New) {
                    $booking->status = BookingStatus::Confirmed;
                }
            } elseif (! $booking->isPaid()) {
                $booking->payment_status = PaymentStatus::Unpaid;
            }
            $booking->save();
        });
    }
}
