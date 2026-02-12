<?php

namespace App\Repositories;

interface PayoutRequestRepositoryInterface extends BaseRepositoryInterface
{
  public function findByUserId($userId);
}
