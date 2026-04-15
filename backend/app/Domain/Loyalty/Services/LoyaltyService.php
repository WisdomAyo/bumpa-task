<?php

namespace App\Domain\Loyalty\Services;

use App\Models\Achievement;
use App\Models\Purchase;
use App\Models\User;

class LoyaltyService
{
    private const POINTS_PER_NAIRA = 1; // 1 point per ₦1 spent

    /**
     * Calculate loyalty points earned from a purchase amount.
     */
    public function calculatePoints(float $amount): int
    {
        return (int) floor($amount * self::POINTS_PER_NAIRA);
    }

    /**
     * Award points to user and update total_spent.
     */
    public function awardPoints(User $user, float $amount): int
    {
        $points = $this->calculatePoints($amount);

        $user->increment('loyalty_points', $points);
        $user->increment('total_spent', $amount);
        $user->refresh();

        return $points;
    }

    /**
     * Get all achievements the user now qualifies for but hasn't unlocked yet.
     *
     * @return \Illuminate\Support\Collection<int, Achievement>
     */
    public function getEligibleAchievements(User $user, Purchase $purchase): \Illuminate\Support\Collection
    {
        $unlockedIds = $user->achievements()->pluck('achievements.id');

        return Achievement::whereNotIn('id', $unlockedIds)
            ->get()
            ->filter(fn (Achievement $a) => $this->qualifies($user, $a, $purchase));
    }

    /**
     * Determine if a user qualifies for a given achievement.
     */
    public function qualifies(User $user, Achievement $achievement, Purchase $purchase): bool
    {
        return match ($achievement->condition_type) {
            'purchases_count'  => $user->getPurchasesCount() >= $achievement->condition_value,
            'total_spent'      => $user->total_spent >= $achievement->condition_value,
            'single_purchase'  => $purchase->amount >= $achievement->condition_value,
            default            => false,
        };
    }
}
