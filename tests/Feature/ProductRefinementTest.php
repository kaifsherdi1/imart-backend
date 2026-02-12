<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Cache;

class ProductRefinementTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    $this->seed(\Database\Seeders\RolePermissionSeeder::class);
  }

  public function test_product_auto_generates_sku_and_barcode()
  {
    $category = Category::create(['name' => 'Test Cat', 'slug' => 'test-cat', 'status' => true]);

    $product = Product::create([
      'name' => 'Refined Product',
      'price' => 100,
      'category_id' => $category->id,
      'status' => 'active'
    ]);

    $this->assertNotNull($product->sku);
    $this->assertNotNull($product->barcode);
    $this->assertNotNull($product->slug);
  }

  public function test_product_search_and_filtering()
  {
    Product::factory()->create(['name' => 'Alpha Product', 'sku' => 'ALPHA-1']);
    Product::factory()->create(['name' => 'Beta Product', 'sku' => 'BETA-1']);

    $repository = app(\App\Repositories\ProductRepository::class);

    $results = $repository->getFiltered(['search' => 'Alpha']);
    $this->assertEquals(1, $results->total());
    $this->assertEquals('Alpha Product', $results->first()->name);
  }

  public function test_product_caching_and_invalidation()
  {
    $repository = app(\App\Repositories\ProductRepository::class);
    $category = Category::create(['name' => 'Cache Cat', 'slug' => 'cache-cat', 'status' => true]);

    // Create initial product using direct create
    Product::create([
      'name' => 'Cached Product',
      'category_id' => $category->id,
      'price' => 100,
      'status' => 'active'
    ]);

    // First call - caches result
    $repository->getFiltered([]);
    $versionBefore = Cache::get('products_cache_version');

    // Create new product - should increment version
    Product::create([
      'name' => 'New Product',
      'category_id' => $category->id,
      'price' => 200,
      'status' => 'active'
    ]);

    $versionAfter = Cache::get('products_cache_version');

    $this->assertNotEquals($versionBefore, $versionAfter);
  }
}
