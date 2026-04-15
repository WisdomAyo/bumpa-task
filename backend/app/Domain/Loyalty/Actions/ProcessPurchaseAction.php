<?php

namespace App\Domain\Loyalty\Actions;

use App\Domain\Loyalty\Events\PurchaseMade;
use App\Domain\Loyalty\Services\LoyaltyService;
use App\Models\Purchase;
use App\Models\User;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Support\Str;

class ProcessPurchaseAction
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly LoyaltyService $loyaltyService,
    ) {}

    /**
     * Process a purchase: verify payment, save record, award points, fire event.
     *
     * @param  float  $amount
     * @param  string $reference  Pre-generated or from gateway initialize()
     * @return Purchase
     */
    public function execute(User $user, float $amount, string $reference): Purchase
    {
        // Verify with payment gateway
        $verification = $this->gateway->verify($reference);

        $purchase = Purchase::create([
            'user_id'          => $user->id,
            'amount'           => $amount,
            'reference'        => $reference,
            'status'           => $verification['status'],
            'payment_provider' => config('app.payment_gateway', 'mock'),
            'metadata'         => $verification,
        ]);

        if ($purchase->isSuccessful()) {
            $this->loyaltyService->awardPoints($user, $amount);

            event(new PurchaseMade($user, $purchase));
        }

        return $purchase;
    }
}
