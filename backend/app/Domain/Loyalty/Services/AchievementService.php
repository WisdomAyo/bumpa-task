<?php

namespace App\Domain\Loyalty\Services;

use App\Domain\Loyalty\Actions\UnlockAchievementAction;
use App\Domain\Loyalty\Actions\UnlockBadgeAction;
use App\Models\Purchase;
use App\Models\User;

class AchievementService
{
    public function __construct(
        private readonly LoyaltyService $loyaltyService,
        private readonly UnlockAchievementAction $unlockAchievement,
        private readonly UnlockBadgeAction $unlockBadge,
    ) {}

    /**
     * Check all achievements for the user after a purchase and unlock eligible ones.
     *
     * @return array<int, \App\Models\Achievement>  Newly unlocked achievements
     */
    public function checkAndUnlock(User $user, Purchase $purchase): array
    {
        $eligible   = $this->loyaltyService->getEligibleAchievements($user, $purchase);
        $unlocked   = [];

        foreach ($eligible as $achievement) {
            $this->unlockAchievement->execute($user, $achievement);
            $unlocked[] = $achievement;
        }

        // Check if the user earned a new badge
        $this->unlockBadge->execute($user);

        return $unlocked;
    }
}
