<?php
namespace Database\Seeders;

use App\Models\HouseOwner;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Building;
use App\Models\Flat;
use App\Models\BillCategory;
use App\Models\Bill;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // admin
        User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password'), 'role' => 'admin']);

        // owners and data
        for ($i = 1; $i <= 3; $i++) {
            $owner = User::create(['name' => "Owner $i", 'email' => "owner{$i}@example.com", 'password' => bcrypt('password'), 'role' => 'owner']);
            HouseOwner::create([
                'user_id' => $owner->id,
                'name' => "Owner $i",
                'phone' => '1234567890',
                'created_by' => 1, // assuming admin created
            ]);
            $building = Building::create(['owner_id' => $owner->id, 'name' => "Building {$i}", 'address' => "Address {$i}"]);
            BillCategory::create(['owner_id' => $owner->id, 'name' => 'Maintenance']);
            for ($j = 1; $j <= 5; $j++) {
                $flat = Flat::create(['building_id' => $building->id, 'owner_id' => $owner->id, 'number' => "{$j}", 'floor' => 1]);
                $tenent = User::create(['name' => "Tenant {$i}-{$j}", 'email' => "tenant{$i}-{$j}@example.com", 'password' => bcrypt('password'), 'role' => 'tenant']);
                Tenant::create([
                    'owner_id' => $owner->id,
                    'user_id' => $tenent->id,
                    'flat_id' => $flat->id,
                    'name' => $owner->name,
                    'email' => $owner->email,
                ]);
            }
        }

        // bills sample
        $owner = User::where('role', 'owner')->first();
        $flat = Flat::where('owner_id', $owner->id)->first();
        if ($flat) {
            Bill::create(['owner_id' => $owner->id, 'flat_id' => $flat->id, 'bill_category_id' => 1, 'amount' => 120.50, 'month' => now()->format('Y-m'), 'type' => 'rent', 'status' => 'pending']);
        }
    }
}
