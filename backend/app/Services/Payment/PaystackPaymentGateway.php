<?php

namespace App\Services\Payment;

use Illuminate\Http\Client\Factory as Http;
use Illuminate\Support\Facades\Http as HttpFacade;
use RuntimeException;

class PaystackPaymentGateway implements PaymentGatewayInterface
{
    private string $secretKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key');
        $this->baseUrl   = config('services.paystack.base_url', 'https://api.paystack.co');
    }

    public function initialize(float $amount, string $email, string $reference): array
    {
        $response = HttpFacade::withToken($this->secretKey)
            ->post("{$this->baseUrl}/transaction/initialize", [
                'amount'    => (int) ($amount * 100), // convert to kobo
                'email'     => $email,
                'reference' => $reference,
            ]);

        if (! $response->successful() || ! $response->json('status')) {
            throw new RuntimeException('Paystack initialization failed: ' . $response->json('message'));
        }

        $data = $response->json('data');

        return [
            'authorization_url' => $data['authorization_url'],
            'reference'         => $data['reference'],
            'access_code'       => $data['access_code'],
        ];
    }

    public function verify(string $reference): array
    {
        $response = HttpFacade::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transaction/verify/{$reference}");

        if (! $response->successful() || ! $response->json('status')) {
            throw new RuntimeException('Paystack verification failed: ' . $response->json('message'));
        }

        $data = $response->json('data');

        return [
            'status'    => $data['status'] === 'success' ? 'successful' : 'failed',
            'amount'    => $data['amount'] / 100, // convert from kobo
            'reference' => $data['reference'],
        ];
    }

    public function refund(string $reference, float $amount): bool
    {
        $response = HttpFacade::withToken($this->secretKey)
            ->post("{$this->baseUrl}/refund", [
                'transaction' => $reference,
                'amount'      => (int) ($amount * 100),
            ]);

        return $response->successful() && $response->json('status');
    }
}
