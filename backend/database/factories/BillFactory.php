<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BillFactory extends Factory
{
    public function definition()
    {
        return [
            'amount' => $this->faker->randomFloat(2, 50, 500),
            'month' => now()->format('Y-m'),
            'type' => 'rent',
            'status' => 'pending'
        ];
    }
}
