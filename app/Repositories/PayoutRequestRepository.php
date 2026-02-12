<?php

namespace App\Repositories;

use App\Models\PayoutRequest;

class PayoutRequestRepository extends BaseRepository implements PayoutRequestRepositoryInterface
{
  public function __construct(PayoutRequest $model)
  {
    parent::__construct($model);
  }

  public function findByUserId($userId)
  {
    return $this->model->where('user_id', $userId)->get();
  }
}
