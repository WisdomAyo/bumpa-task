<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'name'            => 'First Purchase',
                'description'     => 'Complete your very first purchase.',
                'condition_type'  => 'purchases_count',
                'condition_value' => 1,
                'points_reward'   => 100,
            ],
            [
                'name'            => 'Loyal Customer',
                'description'     => 'Make 5 successful purchases.',
                'condition_type'  => 'purchases_count',
                'condition_value' => 5,
                'points_reward'   => 300,
            ],
            [
                'name'            => 'High Roller',
                'description'     => 'Make a single purchase of ₦5,000 or more.',
                'condition_type'  => 'single_purchase',
                'condition_value' => 5000,
                'points_reward'   => 250,
            ],
            [
                'name'            => 'Big Spender',
                'description'     => 'Spend a total of ₦10,000 or more.',
                'condition_type'  => 'total_spent',
                'condition_value' => 10000,
                'points_reward'   => 500,
            ],
            [
                'name'            => 'Century Club',
                'description'     => 'Spend a total of ₦100,000 or more.',
                'condition_type'  => 'total_spent',
                'condition_value' => 100000,
                'points_reward'   => 1000,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['name' => $achievement['name']],
                $achievement
            );
        }
    }
}
