<?php

namespace App\Repositories;

interface WishlistRepositoryInterface extends BaseRepositoryInterface
{
  public function findByUserId(int $userId);
  public function findByProduct(int $userId, int $productId, ?int $variantId = null);
}
