<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AchievementResource;
use App\Http\Resources\BadgeResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserAchievementController extends Controller
{
    /**
     * Return a user's achievements, current badge, and loyalty stats.
     */
    public function show(User $user): JsonResponse
    {
        $user->load('achievements.badge');

        $badge        = $user->currentBadge();
        $achievements = $user->achievements;

        return response()->json([
            'user' => [
                'id'             => $user->id,
                'name'           => $user->name,
                'email'          => $user->email,
                'loyalty_points' => $user->loyalty_points,
                'total_spent'    => $user->total_spent,
            ],
            'current_badge'  => $badge ? new BadgeResource($badge) : null,
            'achievements'   => AchievementResource::collection($achievements),
            'next_badge'     => $this->getNextBadge($user),
        ]);
    }

    private function getNextBadge(User $user): ?array
    {
        $count = $user->achievements()->count();

        $next = \App\Models\Badge::where('min_achievements', '>', $count)
            ->orderBy('min_achievements')
            ->first();

        if (! $next) {
            return null;
        }

        return [
            'name'               => $next->name,
            'color'              => $next->color,
            'achievements_needed' => $next->min_achievements - $count,
        ];
    }
}
