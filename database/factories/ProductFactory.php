<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->word(),
            'description' => $this->faker->text(),
            'image' => $this->faker->imageUrl(),
            'stock' => $this->faker->randomDigit(),
            'price' => $this->faker->randomDigit(),
//            'sale_price' => $this->faker->randomDigit(),
//            'sale_start_date' => $this->faker->date(),
//            'sale_end_date' => $this->faker->date(),
        ];
    }
}
