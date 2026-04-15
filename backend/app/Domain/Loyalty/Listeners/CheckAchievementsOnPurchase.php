<?php

namespace App\Domain\Loyalty\Listeners;

use App\Domain\Loyalty\Events\PurchaseMade;
use App\Domain\Loyalty\Services\AchievementService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CheckAchievementsOnPurchase implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'default';

    public function __construct(private readonly AchievementService $achievementService) {}

    public function handle(PurchaseMade $event): void
    {
        $this->achievementService->checkAndUnlock($event->user, $event->purchase);
    }
}
