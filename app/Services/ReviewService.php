<?php

namespace App\Services;

use App\Repositories\ReviewRepositoryInterface;

class ReviewService extends BaseService
{
  public function __construct(ReviewRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function approveReview(int $id)
  {
    return $this->repository->update($id, ['status' => true]);
  }

  public function getProductReviews(int $productId, bool $onlyApproved = true)
  {
    if ($onlyApproved) {
      return $this->repository->getApprovedReviews($productId);
    }
    return $this->repository->getByProduct($productId);
  }
}
