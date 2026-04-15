<?php

namespace App\Domain\Loyalty\Listeners;

use App\Domain\Loyalty\Events\AchievementUnlocked;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendAchievementNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'notifications';

    public function handle(AchievementUnlocked $event): void
    {
        Log::info('Achievement unlocked', [
            'user_id'        => $event->user->id,
            'user_email'     => $event->user->email,
            'achievement'    => $event->achievement->name,
            'points_awarded' => $event->achievement->points_reward,
        ]);

        // In production: dispatch Mail::to($event->user)->send(new AchievementUnlockedMail($event->achievement));
    }
}
