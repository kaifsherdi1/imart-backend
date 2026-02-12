<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use Tests\TestCase;

class ApiAllTest extends TestCase
{
  use RefreshDatabase, WithFaker;

  protected function setUp(): void
  {
    parent::setUp();
    $this->withoutMockingConsoleOutput();

    // Run seeders
    $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);

    // Create Passport keys and personal access client without running migrations again
    $this->artisan('passport:keys', ['--force' => true]);

    $this->artisan('passport:client', [
      '--personal' => true,
      '--name' => 'Test Personal Access Client',
      '--no-interaction' => true,
    ]);
  }



  /** @test */
  public function it_can_register_a_user()
  {
    $response = $this->postJson('/api/v1/register', [
      'name' => 'Test User',
      'email' => 'test@example.com',
      'password' => 'password',
      'password_confirmation' => 'password',
    ]);

    $response->assertStatus(201)
      ->assertJsonStructure(['success', 'data' => ['user', 'token']]);
  }

  /** @test */
  public function it_can_login_a_user()
  {
    $user = User::factory()->create(['password' => bcrypt('password')]);

    $response = $this->postJson('/api/v1/login', [
      'email' => $user->email,
      'password' => 'password',
    ]);

    $response->assertStatus(200)
      ->assertJsonStructure(['success', 'data' => ['user', 'token']]);
  }

  /** @test */
  public function it_can_get_authenticated_user()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);

    $response = $this->getJson('/api/v1/me');

    $response->assertStatus(200)
      ->assertJsonPath('data.id', $user->id);
  }

  /** @test */
  public function it_can_crud_categories()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);

    // Create
    $response = $this->postJson('/api/v1/categories', ['name' => 'Electronics']);
    $response->assertStatus(201);
    $categoryId = $response->json('data.id');

    // List
    $this->getJson('/api/v1/categories')->assertStatus(200);

    // Show
    $this->getJson("/api/v1/categories/{$categoryId}")->assertStatus(200);

    // Update
    $this->putJson("/api/v1/categories/{$categoryId}", ['name' => 'Gadgets'])->assertStatus(200);

    // Delete
    $this->deleteJson("/api/v1/categories/{$categoryId}")->assertStatus(200);
  }

  /** @test */
  public function it_can_crud_products()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);
    $category = Category::factory()->create();
    $brand = Brand::factory()->create();

    // Create
    $response = $this->postJson('/api/v1/products', [
      'category_id' => $category->id,
      'brand_id' => $brand->id,
      'name' => 'iPhone 15',
      'sku' => 'IPHONE15',
      'price' => 999.99,
      'stock_quantity' => 50,
    ]);
    $response->assertStatus(201);
    $productId = $response->json('data.id');

    // Update
    $this->putJson("/api/v1/products/{$productId}", ['name' => 'iPhone 15 Pro'])->assertStatus(200);

    // List
    $this->getJson('/api/v1/products')->assertStatus(200);
  }

  /** @test */
  public function it_can_place_an_order()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);

    $response = $this->postJson('/api/v1/orders', [
      'subtotal' => 100,
      'grand_total' => 110,
      'payment_method' => 'cod',
    ]);

    $response->assertStatus(201)
      ->assertJsonPath('data.status', 'pending');
  }

  /** @test */
  public function it_can_submit_and_approve_reviews()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);
    $product = Product::factory()->create();

    // Submit
    $response = $this->postJson('/api/v1/reviews', [
      'product_id' => $product->id,
      'rating' => 5,
      'comment' => 'Great product!',
    ]);
    $response->assertStatus(201);
    $reviewId = $response->json('data.id');

    // Approve
    $this->postJson("/api/v1/reviews/{$reviewId}/approve")->assertStatus(200);

    // List for product
    $this->getJson("/api/v1/products/{$product->id}/reviews")->assertStatus(200);
  }

  /** @test */
  public function it_can_manage_notifications()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);

    // List
    $this->getJson('/api/v1/notifications')->assertStatus(200);

    // Unread count
    $this->getJson('/api/v1/notifications/unread')->assertStatus(200);

    // Mark as read
    $this->postJson('/api/v1/notifications/mark-as-read')->assertStatus(200);
  }

  /** @test */
  public function it_can_perform_advanced_crud_on_categories()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);
    $category = Category::factory()->create();

    // Soft delete
    $this->deleteJson("/api/v1/categories/{$category->id}")->assertStatus(200);
    $this->assertSoftDeleted('categories', ['id' => $category->id]);

    // Restore
    $this->postJson("/api/v1/categories/{$category->id}/restore")->assertStatus(200);
    $this->assertDatabaseHas('categories', ['id' => $category->id, 'deleted_at' => null]);

    // Force Delete
    $this->deleteJson("/api/v1/categories/{$category->id}/force")->assertStatus(200);
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
  }

  /** @test */
  public function it_can_export_data()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);

    $this->getJson('/api/v1/categories/export')->assertStatus(200);
    $this->getJson('/api/v1/products/export')->assertStatus(200);
  }

  /** @test */
  public function it_can_download_order_invoice()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);
    $order = Order::factory()->create(['user_id' => $user->id]);

    $this->getJson("/api/v1/orders/{$order->id}/invoice")->assertStatus(200);
  }

  /** @test */
  public function it_can_manage_addresses_and_payments()
  {
    $user = User::factory()->create();
    Passport::actingAs($user);

    // Address
    $response = $this->postJson('/api/v1/addresses', [
      'type' => 'shipping',
      'first_name' => 'John',
      'last_name' => 'Doe',
      'address_line_1' => '123 Main St',
      'city' => 'New York',
      'state' => 'NY',
      'zip_code' => '10001',
      'country' => 'USA',
      'phone' => '1234567890',
    ]);

    $response->assertStatus(201);

    $this->getJson('/api/v1/addresses')->assertStatus(200);

    // Payments
    $this->getJson('/api/v1/payments')->assertStatus(200);
  }
}
