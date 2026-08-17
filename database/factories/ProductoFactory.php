<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Database\Factories\CategoryFactory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name=fake()->words(2, true);
        $imageUrl = Str::replace(' ', '+', $name);
        return [
            'category_id' => CategoryFactory::new(),
            'name' => $name,
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 1000),
            'rating' => fake()->randomFloat(1, 1, 5),
            'stock' => fake()->numberBetween(10, 100),
            'quantity_sold' => fake()->numberBetween(0, 100),
            'featured_image' => "https://placehold.co/600x400/orange/white?text=$imageUrl",
        ];
    }
}

