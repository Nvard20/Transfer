<?php

namespace App\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Ameriabank vPOS (REST API v3):
 *   1. POST /api/VPOS/InitPayment      -> PaymentID
 *   2. customer pays on /Payments/Pay?id=PaymentID
 *   3. bank sends the customer to BackURL?orderID=..&resposneCode=..&paymentID=..
 *   4. POST /api/VPOS/GetPaymentDetails -> ResponseCode "00" means approved
 * Check the field names and the test order range against the documentation your bank gives you.
 */
class AmeriaGateway implements PaymentGateway
{
    private array $config;

    public function __construct()
    {
        $this->config = config('payment.ameria');
    }

    public function name(): string
    {
        return 'ameria';
    }

    private function baseUrl(): string
    {
        return $this->config['test_mode'] ? $this->config['test_url'] : $this->config['live_url'];
    }

    private function credentials(): array
    {
        if (! $this->config['client_id'] || ! $this->config['username'] || ! $this->config['password']) {
            throw new RuntimeException('Ameriabank vPOS credentials are not set (AMERIA_* in .env).');
        }

        return [
            'ClientID' => $this->config['client_id'],
            'Username' => $this->config['username'],
            'Password' => $this->config['password'],
        ];
    }

    private function amount(Payment $payment): int
    {
        return $this->config['test_mode'] ? $this->config['test_amount'] : $payment->amount;
    }

    public function start(Payment $payment, string $returnUrl, string $lang): string
    {
        $response = Http::timeout(20)->acceptJson()->post($this->baseUrl().'/api/VPOS/InitPayment', $this->credentials() + [
            'Currency' => $this->config['currency'],
            'Description' => 'Booking '.$payment->booking->code,
            'OrderID' => $payment->order_id,
            'Amount' => $this->amount($payment),
            'BackURL' => $returnUrl,
        ])->throw()->json();

        if ((int) ($response['ResponseCode'] ?? 0) !== 1 || empty($response['PaymentID'])) {
            $payment->update(['status' => 'failed', 'response' => $response]);
            throw new RuntimeException('Ameriabank InitPayment failed: '.($response['ResponseMessage'] ?? 'unknown error'));
        }

        $payment->update(['gateway_payment_id' => $response['PaymentID'], 'response' => $response]);

        $bankLang = ['hy' => 'am', 'en' => 'en', 'ru' => 'ru'][$lang] ?? 'en';

        return $this->baseUrl().'/Payments/Pay?id='.urlencode($response['PaymentID']).'&lang='.$bankLang;
    }

    public function orderIdFromReturn(Request $request): ?int
    {
        return $request->integer('orderID') ?: null;
    }

    public function verify(Payment $payment, Request $request): PaymentResult
    {
        if (! $payment->gateway_payment_id) {
            return new PaymentResult(false, ['error' => 'no payment id']);
        }

        $credentials = $this->credentials();
        $details = Http::timeout(20)->acceptJson()->post($this->baseUrl().'/api/VPOS/GetPaymentDetails', [
            'PaymentID' => $payment->gateway_payment_id,
            'Username' => $credentials['Username'],
            'Password' => $credentials['Password'],
        ])->throw()->json();

        $approved = ($details['ResponseCode'] ?? null) === '00'
            && (int) ($details['OrderID'] ?? 0) === $payment->order_id
            && (float) ($details['Amount'] ?? 0) >= $this->amount($payment);

        return new PaymentResult($approved, $details, $payment->gateway_payment_id);
    }
}
