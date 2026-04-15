<?php

namespace Tests\Unit;

use App\Domain\Loyalty\Services\LoyaltyService;
use App\Models\Achievement;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoyaltyServiceTest extends TestCase
{
    use RefreshDatabase;

    private LoyaltyService $loyaltyService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->loyaltyService = new LoyaltyService();
    }

    public function tapPoints(): void
    {
        $points = $this->loyaltyService->calculatePoints(100.50);
        $this->assertEquals(100, $points);

        $points2 = $this->loyaltyService->calculatePoints(5000);
        $this->assertEquals(5000, $points2);
    }

    public function test_award_points_updates_user_stats(): void
    {
        $user = User::factory()->create();

        $points = $this->loyaltyService->awardPoints($user, 5000);

        $this->assertEquals(5000, $points);
        $this->assertEquals(5000, $user->loyalty_points);
        $this->assertEquals(5000.00, $user->total_spent);
    }

    public function test_eligibility_for_purchases_count_achievement(): void
    {
        $user = User::factory()->create();
        $achievement = Achievement::factory()->create([
            'condition_type' => 'purchases_count',
            'condition_value' => 5,
        ]);

        $purchase = Purchase::factory()->make(['amount' => 100]);

        Purchase::factory()->count(4)->create(['user_id' => $user->id, 'status' => 'successful']);
        $this->assertFalse($this->loyaltyService->qualifies($user, $achievement, $purchase));

        Purchase::factory()->create(['user_id' => $user->id, 'status' => 'successful']);
        $this->assertTrue($this->loyaltyService->qualifies($user, $achievement, $purchase));
    }
}
