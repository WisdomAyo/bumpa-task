<?php

namespace App\Services\Payment;

interface PaymentGatewayInterface
{
    /**
     * Initialize a payment transaction.
     *
     * @param  float   $amount    Amount in NGN (kobo will be handled internally)
     * @param  string  $email     Customer email
     * @param  string  $reference Unique reference
     * @return array{authorization_url: string, reference: string, access_code: string}
     */
    public function initialize(float $amount, string $email, string $reference): array;

    /**
     * Verify a completed transaction.
     *
     * @param  string $reference
     * @return array{status: string, amount: float, reference: string}
     */
    public function verify(string $reference): array;

    /**
     * Refund a transaction.
     *
     * @param  string $reference
     * @param  float  $amount
     * @return bool
     */
    public function refund(string $reference, float $amount): bool;
}
