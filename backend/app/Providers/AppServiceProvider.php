<?php

namespace App\Providers;

use App\Domain\Loyalty\Events\AchievementUnlocked;
use App\Domain\Loyalty\Events\BadgeUnlocked;
use App\Domain\Loyalty\Events\PurchaseMade;
use App\Domain\Loyalty\Listeners\CheckAchievementsOnPurchase;
use App\Domain\Loyalty\Listeners\SendAchievementNotification;
use App\Domain\Loyalty\Listeners\SendBadgeNotification;
use App\Services\Payment\MockPaymentGateway;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\PaystackPaymentGateway;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind payment gateway based on env config (Strategy Pattern)
        $this->app->bind(PaymentGatewayInterface::class, function ($app) {
            return match (config('app.payment_gateway', 'mock')) {
                'paystack' => new PaystackPaymentGateway(),
                default    => new MockPaymentGateway(),
            };
        });
    }

    public function boot(): void
    {
        // Register event-listener mappings
        Event::listen(PurchaseMade::class, CheckAchievementsOnPurchase::class);
        Event::listen(AchievementUnlocked::class, SendAchievementNotification::class);
        Event::listen(BadgeUnlocked::class, SendBadgeNotification::class);
    }
}
