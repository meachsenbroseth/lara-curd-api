<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ComputerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'model' => $this->faker->word() . ' ' . $this->faker->numberBetween(100, 999),
            'brand' => $this->faker->randomElement(['Asus', 'Apple', 'Dell', 'HP', 'Lenovo']),
            'description' => $this->faker->sentence(15),
            'price' => $this->faker->numberBetween(500, 3000),
            'image' => $this->faker->imageUrl(640, 480, 'technics'), // Generates a fake image URL
        ];
    }
}
