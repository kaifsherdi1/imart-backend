<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
  public function definition(): array
  {
    $subtotal = $this->faker->randomFloat(2, 50, 500);
    return [
      'user_id' => User::factory(),
      'order_number' => 'ORD-' . strtoupper(Str::random(10)),
      'subtotal' => $subtotal,
      'grand_total' => $subtotal + 10, // Simulate tax/shipping
      'status' => 'pending',
    ];
  }
}
