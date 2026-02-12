<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductExport;
use App\Exports\CategoryExport;

class OrderReportingTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    $this->seed(\Database\Seeders\RolePermissionSeeder::class);
  }

  public function test_user_can_download_invoice()
  {
    $user = User::factory()->create();
    $user->assignRole('customer');
    $user->givePermissionTo('place orders');

    $order = Order::create([
      'order_number' => 'ORD-123',
      'user_id' => $user->id,
      'subtotal' => 100,
      'grand_total' => 100,
      'status' => 'completed',
      'payment_status' => 'paid',
      'payment_method' => 'cod'
    ]);

    // Updated route to match api.php (no v1 prefix)
    $response = $this->actingAs($user)->getJson("/api/orders/{$order->id}/invoice");

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
  }

  public function test_admin_can_export_products()
  {
    Excel::fake();

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    // Updated route
    $response = $this->actingAs($admin)->getJson('/api/export/products');

    $response->assertStatus(200);
    Excel::assertDownloaded('products.xlsx', function (ProductExport $export) {
      return true;
    });
  }

  public function test_admin_can_export_categories()
  {
    Excel::fake();

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    // Updated route
    $response = $this->actingAs($admin)->getJson('/api/export/categories');

    $response->assertStatus(200);
    Excel::assertDownloaded('categories.xlsx', function (CategoryExport $export) {
      return true;
    });
  }
}
