<?php

namespace App\Repositories;

use App\Models\Wishlist;

class WishlistRepository extends BaseRepository implements WishlistRepositoryInterface
{
  public function __construct(Wishlist $model)
  {
    parent::__construct($model);
  }

  public function findByUserId(int $userId)
  {
    return $this->model->where('user_id', $userId)->get();
  }

  public function findByProduct(int $userId, int $productId, ?int $variantId = null)
  {
    return $this->model->where('user_id', $userId)
      ->where('product_id', $productId)
      ->where('product_variant_id', $variantId)
      ->first();
  }
}
