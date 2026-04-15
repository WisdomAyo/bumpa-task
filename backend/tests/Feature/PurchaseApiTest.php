<?php

namespace Tests\Feature;

use App\Domain\Loyalty\Events\PurchaseMade;
use App\Models\Achievement;
use App\Models\Badge;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PurchaseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_make_a_purchase(): void
    {
        Event::fake([PurchaseMade::class]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/purchases', [
            'amount' => 5000,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('purchase.amount', '5000.00');

        $this->assertDatabaseHas('purchases', [
            'user_id' => $user->id,
            'amount' => 5000,
            'status' => 'successful',
        ]);

        $this->assertEquals(5000, $user->fresh()->loyalty_points);
        $this->assertEquals(5000, $user->fresh()->total_spent);

        Event::assertDispatched(PurchaseMade::class, function ($e) use ($user) {
            return $e->user->id === $user->id && $e->purchase->amount == 5000;
        });
    }
}
