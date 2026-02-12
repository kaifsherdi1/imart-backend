<?php

namespace App\Repositories;

interface InventoryRepositoryInterface extends BaseRepositoryInterface
{
  public function getLogsByProduct(int $productId);
  public function getLogsByVariant(int $variantId);
}
