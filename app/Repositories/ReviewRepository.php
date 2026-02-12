<?php

namespace App\Repositories;

use App\Models\Review;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
  public function __construct(Review $model)
  {
    parent::__construct($model);
  }

  public function getByProduct(int $productId)
  {
    return $this->model->where('product_id', $productId)->latest()->get();
  }

  public function getApprovedReviews(int $productId)
  {
    return $this->model->where('product_id', $productId)
      ->where('status', true)
      ->latest()
      ->get();
  }
}
