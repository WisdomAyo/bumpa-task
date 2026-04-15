<?php

namespace App\Domain\Loyalty\Listeners;

use App\Domain\Loyalty\Events\BadgeUnlocked;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendBadgeNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'notifications';

    public function handle(BadgeUnlocked $event): void
    {
        Log::info('Badge earned', [
            'user_id'    => $event->user->id,
            'user_email' => $event->user->email,
            'badge'      => $event->badge->name,
            'color'      => $event->badge->color,
        ]);

        // In production: dispatch Mail::to($event->user)->send(new BadgeUnlockedMail($event->badge));
    }
}
