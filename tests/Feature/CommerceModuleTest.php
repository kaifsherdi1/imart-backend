<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceModuleTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    $this->seed(\Database\Seeders\RolePermissionSeeder::class);
  }

  public function test_can_add_to_cart_as_guest()
  {
    $product = Product::factory()->create(['price' => 100]);

    $response = $this->postJson('/api/cart', [
      'product_id' => $product->id,
      'quantity' => 2
    ]);

    $response->assertStatus(200)
      ->assertJsonPath('success', true)
      ->assertJsonPath('data.product_id', $product->id);

    $this->getJson('/api/cart')
      ->assertStatus(200)
      ->assertJsonCount(1, 'data.items');
  }

  public function test_can_toggle_wishlist_as_authenticated_user()
  {
    $user = User::factory()->create();
    $user->assignRole('customer');
    $product = Product::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->postJson('/api/wishlist', [
      'product_id' => $product->id
    ]);

    $response->assertStatus(200)
      ->assertJsonPath('success', true);

    $this->assertDatabaseHas('wishlists', [
      'user_id' => $user->id,
      'product_id' => $product->id
    ]);

    // Toggle off
    $this->actingAs($user, 'sanctum')->postJson('/api/wishlist', [
      'product_id' => $product->id
    ]);

    $this->assertDatabaseMissing('wishlists', [
      'user_id' => $user->id,
      'product_id' => $product->id
    ]);
  }
}
