<?php

namespace App\Repositories;

interface ReviewRepositoryInterface extends BaseRepositoryInterface
{
  public function getByProduct(int $productId);
  public function getApprovedReviews(int $productId);
}
