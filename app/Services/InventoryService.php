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

  public function adjustStock(int $productId, int $adjustment, string $reason, int $variantId = null)
  {
    if ($variantId) {
      $model = ProductVariant::findOrFail($variantId);
    }
    else {
      $model = Product::findOrFail($productId);
    }

    $model->stock += $adjustment;
    $model->save();

    return $this->repository->create([
      'product_id' => $productId,
      'variant_id' => $variantId,
      'adjustment' => $adjustment,
      'new_stock' => $model->stock,
      'reason' => $reason,
      'user_id' => auth()->id()
    ]);
  }
}
