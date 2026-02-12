<?php

namespace App\Repositories;

use App\Models\Cart;

class CartRepository extends BaseRepository implements CartRepositoryInterface
{
  public function __construct(Cart $model)
  {
    parent::__construct($model);
  }

  public function findByUserId(int $userId)
  {
    return $this->model->where('user_id', $userId)->where('status', 'active')->latest()->first();
  }

  public function findBySessionId(string $sessionId)
  {
    return $this->model->where('session_id', $sessionId)->where('status', 'active')->latest()->first();
  }
}
