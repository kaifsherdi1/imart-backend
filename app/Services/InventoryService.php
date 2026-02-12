<?php

namespace App\Services;

use App\Repositories\InventoryRepositoryInterface;
use App\Models\Product;
use App\Models\ProductVariant;

class InventoryService extends BaseService
{
  public function __construct(InventoryRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function adjustStock(int $productId, int $adjustment, string $reason, int $variantId = null, $userId = null)
  {
    if ($variantId) {
      $model = ProductVariant::findOrFail($variantId);
    }
    else {
      $model = Product::findOrFail($productId);
    }

    $model->stock_quantity += $adjustment;
    $model->save();

    // Check for Low Stock (Requirement for Phase 2)
    if ($model->manage_stock && $model->stock_quantity <= ($model->low_stock_threshold ?? 5)) {
      $admins = \App\Models\User::role('admin')->get();
      \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\LowStockNotification($model));
      \Illuminate\Support\Facades\Log::warning("Low stock alert for Product ID: {$productId}");
    }

    return $this->repository->create([
      'product_id' => $productId,
      'variant_id' => $variantId,
      'adjustment' => $adjustment,
      'new_stock' => $model->stock_quantity,
      'reason' => $reason,
      'user_id' => $userId ?? auth()->id()
    ]);
  }
}
