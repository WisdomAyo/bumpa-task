<?php

namespace App\Domain\Loyalty\Actions;

use App\Domain\Loyalty\Events\BadgeUnlocked;
use App\Models\Badge;
use App\Models\User;

class UnlockBadgeAction
{
    /**
     * Check if user qualifies for a new badge and fire BadgeUnlocked if so.
     */
    public function execute(User $user): ?Badge
    {
        $badge = $user->currentBadge();

        if ($badge) {
            event(new BadgeUnlocked($user, $badge));
        }

        return $badge;
    }
}
