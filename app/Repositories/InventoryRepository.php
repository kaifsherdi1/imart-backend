<?php

namespace App\Repositories;

use App\Models\InventoryLog;

class InventoryRepository extends BaseRepository implements InventoryRepositoryInterface
{
  public function __construct(InventoryLog $model)
  {
    parent::__construct($model);
  }

  public function getLogsByProduct(int $productId)
  {
    return $this->model->where('product_id', $productId)->latest()->get();
  }

  public function getLogsByVariant(int $variantId)
  {
    return $this->model->where('variant_id', $variantId)->latest()->get();
  }
}
