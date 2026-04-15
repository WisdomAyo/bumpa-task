<?php

namespace App\Services\Payment;

use Illuminate\Support\Str;

/**
 * Mock payment gateway for testing and development.
 * Simulates Paystack responses without making real HTTP calls.
 */
class MockPaymentGateway implements PaymentGatewayInterface
{
    private bool $shouldFail;

    public function __construct(bool $shouldFail = false)
    {
        $this->shouldFail = $shouldFail;
    }

    public function initialize(float $amount, string $email, string $reference): array
    {
        return [
            'authorization_url' => "https://mock.paystack.com/pay/{$reference}",
            'reference'         => $reference,
            'access_code'       => Str::random(40),
        ];
    }

    public function verify(string $reference): array
    {
        return [
            'status'    => $this->shouldFail ? 'failed' : 'successful',
            'amount'    => 5000.00,
            'reference' => $reference,
        ];
    }

    public function refund(string $reference, float $amount): bool
    {
        return ! $this->shouldFail;
    }

    public function simulateFailure(): self
    {
        $this->shouldFail = true;

        return $this;
    }
}
