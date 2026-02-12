<?php

namespace App\Services;

use App\Repositories\OrderRepositoryInterface;
use App\Jobs\ProcessOrder;
use App\Notifications\OrderPlacedNotification;


class OrderService extends BaseService
{
  public function __construct(OrderRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function placeOrder(array $data)
  {
    // Step 1: Calculate Totals
    $subtotal = $data['subtotal'] ?? 0;
    $taxTotal = $this->calculateTax($subtotal);
    $shippingTotal = $this->calculateShipping($subtotal);
    $discountTotal = $data['discount_total'] ?? 0;
    $grandTotal = ($subtotal + $taxTotal + $shippingTotal) - $discountTotal;

    $data['tax_total'] = $taxTotal;
    $data['shipping_total'] = $shippingTotal;
    $data['grand_total'] = $grandTotal;

    $order = $this->repository->create($data);

    // Notify user
    $order->user->notify(new OrderPlacedNotification($order));

    // Dispatch background processing
    \App\Jobs\ProcessOrder::dispatch($order);

    return $order;
  }

  public function calculateTax(float $subtotal): float
  {
    $taxRate = 0.18; // 18% GST default
    return round($subtotal * $taxRate, 2);
  }

  public function calculateShipping(float $subtotal): float
  {
    if ($subtotal >= 1000) {
      return 0.00; // Free shipping over 1000
    }
    return 50.00; // Flat rate shipping
  }

  public function updateStatus(int $id, string $status)
  {
    return $this->repository->update($id, ['status' => $status]);
  }
}
