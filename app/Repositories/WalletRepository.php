<?php

namespace App\Repositories;

use App\Models\Wallet;

class WalletRepository extends BaseRepository implements WalletRepositoryInterface
{
  public function __construct(Wallet $model)
  {
    parent::__construct($model);
  }

  public function findByUserId($userId)
  {
    return $this->model->where('user_id', $userId)->first();
  }
}
