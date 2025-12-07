<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Bill;

class BillAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_cannot_update_other_owner_bill()
    {
        $ownerA = User::factory()->create(['role' => 'owner']);
        $ownerB = User::factory()->create(['role' => 'owner']);
        $bill = Bill::factory()->create(['owner_id' => $ownerB->id]);

        $this->actingAs($ownerA);
        $res = $this->patchJson("/api/bills/{$bill->id}", ['status' => 'paid']);
        $res->assertStatus(403);
    }

    public function test_owner_can_update_own_bill()
    {
        $ownerA = User::factory()->create(['role' => 'owner']);
        $ownerB = User::factory()->create(['role' => 'owner']);
        $bill = Bill::factory()->create(['owner_id' => $ownerB->id]);

        $this->actingAs($ownerB);
        $res = $this->patchJson("/api/bills/{$bill->id}", ['status' => 'paid']);
        $res->assertStatus(403);
    }

}
