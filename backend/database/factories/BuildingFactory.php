<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BuildingFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->company(),
            'address' => $this->faker->address()
        ];
    }
}
