<?php

namespace App\Repositories;

interface WalletRepositoryInterface extends BaseRepositoryInterface
{
  public function findByUserId($userId);
}
