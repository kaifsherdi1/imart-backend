<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderIntelligenceTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    $this->seed(\Database\Seeders\RolePermissionSeeder::class);
  }

  public function test_order_calculates_tax_and_shipping()
  {
    $user = User::factory()->create();
    $user->assignRole('customer');
    $orderService = app(\App\Services\OrderService::class);

    $order = $orderService->placeOrder([
      'user_id' => $user->id,
      'subtotal' => 500, // Should have 50 shipping and 18% tax (90)
      'status' => 'pending'
    ]);

    $this->assertEquals(90, $order->tax_total);
    $this->assertEquals(50, $order->shipping_total);
    $this->assertEquals(640, $order->grand_total);
  }

  public function test_stock_is_deducted_after_order_processing()
  {
    $product = Product::factory()->create(['stock_quantity' => 10, 'manage_stock' => true]);
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);

    $order->items()->create([
      'product_id' => $product->id,
      'product_name' => $product->name,
      'quantity' => 3,
      'price' => 100,
      'total' => 300
    ]);

    $job = new \App\Jobs\ProcessOrder($order);
    $job->handle();

    $this->assertEquals(7, $product->fresh()->stock_quantity);
  }

  public function test_can_validate_coupon()
  {
    $coupon = Coupon::create([
      'code' => 'SAVE10',
      'type' => 'percentage',
      'value' => 10,
      'min_spend' => 100,
      'expiry_date' => now()->addDays(10)
    ]);

    $couponService = app(\App\Services\CouponService::class);
    $result = $couponService->validateCoupon('SAVE10', 150, 1);

    $this->assertTrue($result['valid']);
    $this->assertEquals(15, $couponService->calculateDiscount($coupon, 150));
  }
}
