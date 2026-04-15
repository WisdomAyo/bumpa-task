<?php

namespace Tests\Unit;

use App\Domain\Loyalty\Actions\UnlockAchievementAction;
use App\Domain\Loyalty\Actions\UnlockBadgeAction;
use App\Domain\Loyalty\Services\AchievementService;
use App\Domain\Loyalty\Services\LoyaltyService;
use App\Models\Achievement;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Mockery;
use Tests\TestCase;

class AchievementServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_and_unlock_processes_eligible_achievements(): void
    {
        $user = tap(new User(['id' => 1]))->forceFill([]); // Mock user without DB
        $purchase = new Purchase();
        
        $achievement1 = new Achievement(['id' => 1]);
        $achievement2 = new Achievement(['id' => 2]);
        $eligible = new Collection([$achievement1, $achievement2]);

        $loyaltyService = Mockery::mock(LoyaltyService::class);
        $loyaltyService->shouldReceive('getEligibleAchievements')->once()->with($user, $purchase)->andReturn($eligible);

        $unlockAchievement = Mockery::mock(UnlockAchievementAction::class);
        $unlockAchievement->shouldReceive('execute')->once()->with($user, $achievement1);
        $unlockAchievement->shouldReceive('execute')->once()->with($user, $achievement2);

        $unlockBadge = Mockery::mock(UnlockBadgeAction::class);
        $unlockBadge->shouldReceive('execute')->once()->with($user);

        $service = new AchievementService($loyaltyService, $unlockAchievement, $unlockBadge);

        $result = $service->checkAndUnlock($user, $purchase);

        $this->assertCount(2, $result);
    }
}
