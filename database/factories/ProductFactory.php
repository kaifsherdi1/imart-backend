<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
  public function definition(): array
  {
    $name = $this->faker->unique()->sentence(3);
    return [
      'category_id' => Category::factory(),
      'brand_id' => Brand::factory(),
      'name' => $name,
      'slug' => Str::slug($name),
      'sku' => $this->faker->unique()->bothify('SKU-####'),
      'price' => $this->faker->randomFloat(2, 10, 1000),
      'stock_quantity' => $this->faker->numberBetween(10, 100),
      'status' => true,
    ];
  }
}
