<?php

namespace App\Payments;

final class PaymentResult
{
    public function __construct(
        public readonly bool $paid,
        public readonly array $raw = [],
        public readonly ?string $gatewayPaymentId = null,
    ) {}
}
