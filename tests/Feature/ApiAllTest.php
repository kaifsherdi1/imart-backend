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
use Laravel\Sanctum\Sanctum;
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
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
  }



  /** @test */
  public function it_can_register_a_user()
  {
    $response = $this->postJson('/api/register', [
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

    $response = $this->postJson('/api/login', [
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
    $this->actingAs($user, 'sanctum');

    $response = $this->getJson('/api/me');

    $response->assertStatus(200);
  }

  /** @test */
  public function it_can_crud_categories()
  {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $this->actingAs($user, 'sanctum');

    // Create
    $response = $this->postJson('/api/category', ['name' => 'Electronics']);
    $response->assertStatus(201);
    $categoryId = $response->json('data.id');

    // List
    $this->getJson('/api/category-get-all-paginated')->assertStatus(200);

    // Show
    $this->getJson("/api/category/{$categoryId}")->assertStatus(200);

    // Update
    $this->putJson("/api/category/{$categoryId}", ['name' => 'Gadgets'])->assertStatus(200);

    // Delete
    $this->deleteJson("/api/category/{$categoryId}")->assertStatus(200);
  }

  /** @test */
  public function it_can_crud_products()
  {
    $user = User::factory()->create();
    $user->assignRole('admin');
    $this->actingAs($user, 'sanctum');

    $category = Category::factory()->create();
    $brand = Brand::factory()->create();

    // Create
    $response = $this->postJson('/api/products', [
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
    $this->postJson("/api/products/update/{$productId}", ['name' => 'iPhone 15 Pro'])->assertStatus(200);

    // List
    $this->getJson('/api/products')->assertStatus(200);
  }

  /** @test */
  public function it_can_place_an_order()
  {
    $user = User::factory()->create();
    $user->assignRole('distributor');
    $this->actingAs($user, 'sanctum');

    $response = $this->postJson('/api/user/BuyProduct', [
      'subtotal' => 100,
      'grand_total' => 100,
      'products' => [],
    ]);

    $response->assertStatus(201);
  }

  /** @test */
  public function it_can_manage_addresses_and_payments()
  {
    $user = User::factory()->create();
    $user->assignRole('distributor');
    $this->actingAs($user, 'sanctum');

    // Address
    $response = $this->postJson('/api/address', [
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

    // Banks
    $this->getJson('/api/banks')->assertStatus(200);

    // Wallet
    $this->getJson('/api/wallet/balance')->assertStatus(200);
  }
}
