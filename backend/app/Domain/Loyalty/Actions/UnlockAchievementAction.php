<?php

namespace App\Domain\Loyalty\Actions;

use App\Domain\Loyalty\Events\AchievementUnlocked;
use App\Models\Achievement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UnlockAchievementAction
{
    /**
     * Idempotently unlock an achievement for a user.
     * Fires AchievementUnlocked event if newly unlocked.
     */
    public function execute(User $user, Achievement $achievement): bool
    {
        // Idempotency check — prevent double-unlock
        $alreadyUnlocked = $user->achievements()
            ->where('achievements.id', $achievement->id)
            ->exists();

        if ($alreadyUnlocked) {
            return false;
        }

        DB::transaction(function () use ($user, $achievement) {
            $user->achievements()->attach($achievement->id, [
                'unlocked_at' => now(),
            ]);

            // Award points for this achievement
            if ($achievement->points_reward > 0) {
                $user->addLoyaltyPoints($achievement->points_reward);
            }
        });

        event(new AchievementUnlocked($user, $achievement));

        return true;
    }
}
