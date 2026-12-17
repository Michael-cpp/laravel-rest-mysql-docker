<?php

namespace Database\Factories;

use App\Models\Goods;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Goods>
 */
class GoodsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $color = fake()->randomElement(['red', 'green', 'blue', 'black', 'white', 'yellow', 'orange', 'purple']);

        return [
            // The color is part of the name, so searches like ?search=red find something.
            'name' => ucfirst($color.' '.fake()->word()),
            'color' => $color,
            'weight' => fake()->randomFloat(2, 0.1, 25).' kg',
        ];
    }
}
