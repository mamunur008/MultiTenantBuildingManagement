<?php
namespace Tests\Feature;


use Tests\TestCase;
use App\Models\{HouseOwner, Flat, User};
use Illuminate\Foundation\Testing\RefreshDatabase;


class TenantScopeTest extends TestCase
{
    use RefreshDatabase;


    public function test_owner_can_only_access_own_flats()
    {
        $owner1 = HouseOwner::factory()->create();
        $owner2 = HouseOwner::factory()->create();


        $flat1 = Flat::factory()->create(['house_owner_id' => $owner1->id]);
        $flat2 = Flat::factory()->create(['house_owner_id' => $owner2->id]);


        $user = User::factory()->create(['house_owner_id' => $owner1->id, 'role' => 'owner']);


        $this->actingAs($user);


        $this->get('/owner/flats')->assertJsonMissing(['id' => $flat2->id]);
    }
}