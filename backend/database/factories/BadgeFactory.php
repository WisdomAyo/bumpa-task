<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BadgeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'             => $this->faker->word(),
            'description'      => $this->faker->sentence(),
            'color'            => $this->faker->hexColor(),
            'icon'             => '🏅',
            'min_achievements' => $this->faker->numberBetween(1, 10),
        ];
    }
}
