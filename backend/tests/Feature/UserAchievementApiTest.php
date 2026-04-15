<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Badge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAchievementApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_achievements_and_badge(): void
    {
        $user = User::factory()->create(['loyalty_points' => 500]);
        $badge = Badge::factory()->create(['name' => 'Gold', 'min_achievements' => 1]);
        $achievement = Achievement::factory()->create(['name' => 'First Order', 'badge_id' => $badge->id]);

        $user->achievements()->attach($achievement->id);

        $response = $this->actingAs($user)->getJson("/api/users/{$user->id}/achievements");

        $response->assertStatus(200)
            ->assertJsonPath('current_badge.name', 'Gold')
            ->assertJsonPath('achievements.0.name', 'First Order')
            ->assertJsonPath('user.loyalty_points', 500);
    }
}
