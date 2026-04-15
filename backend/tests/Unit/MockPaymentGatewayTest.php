<?php

namespace Tests\Unit;

use App\Services\Payment\MockPaymentGateway;
use PHPUnit\Framework\TestCase;

class MockPaymentGatewayTest extends TestCase
{
    public function test_initialize_returns_mock_url(): void
    {
        $gateway = new MockPaymentGateway();
        $response = $gateway->initialize(100, 'test@test.com', 'REF123');

        $this->assertEquals('REF123', $response['reference']);
        $this->assertStringContainsString('mock.paystack.com', $response['authorization_url']);
    }

    public function test_verify_success(): void
    {
        $gateway = new MockPaymentGateway();
        $response = $gateway->verify('REF123');

        $this->assertEquals('successful', $response['status']);
    }

    public function test_verify_failure(): void
    {
        $gateway = (new MockPaymentGateway())->simulateFailure();
        $response = $gateway->verify('REF123');

        $this->assertEquals('failed', $response['status']);
    }
}
