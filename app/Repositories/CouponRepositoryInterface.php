<?php

namespace App\Repositories;

interface CouponRepositoryInterface extends BaseRepositoryInterface
{
  public function findByCode(string $code);
}
