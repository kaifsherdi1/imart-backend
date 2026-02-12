<?php

namespace App\Repositories;

use App\Models\BankAccount;

class BankAccountRepository extends BaseRepository implements BankAccountRepositoryInterface
{
  public function __construct(BankAccount $model)
  {
    parent::__construct($model);
  }

  public function findByUserId($userId)
  {
    return $this->model->where('user_id', $userId)->get();
  }

  public function getById($id)
  {
    return $this->find($id);
  }
}
