<?php
namespace Database\Seeders;


use App\Models\HouseOwner;
use Illuminate\Database\Seeder;


class HouseOwnerSeeder extends Seeder
{
    public function run()
    {
        HouseOwner::factory()->count(3)->create();
    }
}
