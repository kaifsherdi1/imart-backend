<?php

namespace App\Services;

use App\Repositories\WishlistRepositoryInterface;

class WishlistService extends BaseService
{
  public function __construct(WishlistRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function toggleItem(int $userId, array $data)
  {
    $existing = $this->repository->findByProduct($userId, $data['product_id'], $data['product_variant_id'] ?? null);

    if ($existing) {
      return $this->repository->delete($existing->id);
    }

    return $this->repository->create([
      'user_id' => $userId,
      'product_id' => $data['product_id'],
      'product_variant_id' => $data['product_variant_id'] ?? null,
    ]);
  }

  public function getWishlist(int $userId)
  {
    return $this->repository->findByUserId($userId);
  }
}
