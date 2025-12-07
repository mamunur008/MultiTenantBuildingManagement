<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FlatFactory extends Factory
{
    public function definition()
    {
        return [
            'number' => $this->faker->bothify('A-##'),
            'floor' => $this->faker->numberBetween(1, 10)
        ];
    }
}
