<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Badge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAchievementApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_users_achievements(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['is_admin' => false, 'loyalty_points' => 200]);

        $response = $this->actingAs($admin)->getJson('/api/admin/users/achievements');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.id', $customer->id)
            ->assertJsonPath('summary.total_users', 1);
    }

    public function test_non_admin_cannot_access_admin_route(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->getJson('/api/admin/users/achievements');

        $response->assertStatus(403);
    }
}
