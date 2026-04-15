<?php

namespace Database\Factories;

use App\Models\Badge;
use Illuminate\Database\Eloquent\Factories\Factory;

class AchievementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'            => $this->faker->words(3, true),
            'description'     => $this->faker->sentence(),
            'condition_type'  => 'purchases_count',
            'condition_value' => $this->faker->numberBetween(1, 10),
            'points_reward'   => $this->faker->numberBetween(10, 100),
            'badge_id'        => Badge::factory(),
        ];
    }
}
