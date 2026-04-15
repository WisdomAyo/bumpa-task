<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\BadgeResource;
use App\Models\Achievement;
use App\Models\Badge;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AdminAchievementController extends Controller
{
    /**
     * List all users with their achievements, badge, and spending stats.
     */
    public function index(): JsonResponse
    {
        $users = User::with(['achievements', 'achievements.badge'])
            ->where('is_admin', false)
            ->orderByDesc('loyalty_points')
            ->paginate(20);

        $data = $users->getCollection()->map(fn (User $user) => [
            'id'                  => $user->id,
            'name'                => $user->name,
            'email'               => $user->email,
            'loyalty_points'      => $user->loyalty_points,
            'total_spent'         => $user->total_spent,
            'achievements_count'  => $user->achievements->count(),
            'current_badge'       => $user->currentBadge()
                ? new BadgeResource($user->currentBadge())
                : null,
        ]);

        return response()->json([
            'data'       => $data,
            'pagination' => [
                'total'        => $users->total(),
                'per_page'     => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
            ],
            'summary'    => [
                'total_users'        => User::where('is_admin', false)->count(),
                'total_achievements' => Achievement::count(),
                'total_badges'       => Badge::count(),
            ],
        ]);
    }
}
