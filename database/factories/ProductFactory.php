<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        return [
           'name' => $this->faker->productName ?? $this->faker->words(2, true),
           'description' => $this->faker->sentence(),
           'price' => $this->faker->randomFloat(2, 1000, 1000000),
           'stock' => $this->faker->numberBetween(0,100)
        ];
    }
}
