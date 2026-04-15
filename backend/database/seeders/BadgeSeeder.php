<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name'             => 'Bronze',
                'description'      => 'Awarded for your first achievement.',
                'color'            => '#CD7F32',
                'icon'             => '🥉',
                'min_achievements' => 1,
            ],
            [
                'name'             => 'Silver',
                'description'      => 'Unlock 3 achievements to earn this tier.',
                'color'            => '#C0C0C0',
                'icon'             => '🥈',
                'min_achievements' => 3,
            ],
            [
                'name'             => 'Gold',
                'description'      => 'Unlock 5 achievements to reach the Gold tier.',
                'color'            => '#FFD700',
                'icon'             => '🥇',
                'min_achievements' => 5,
            ],
            [
                'name'             => 'Platinum',
                'description'      => 'The elite tier. Unlock all 7+ achievements.',
                'color'            => '#E5E4E2',
                'icon'             => '💎',
                'min_achievements' => 7,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['name' => $badge['name']], $badge);
        }
    }
}
