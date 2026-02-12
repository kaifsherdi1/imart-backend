<?php

namespace App\Repositories;

use App\Models\Coupon;

class CouponRepository extends BaseRepository implements CouponRepositoryInterface
{
  public function __construct(Coupon $model)
  {
    parent::__construct($model);
  }

  public function findByCode(string $code)
  {
    return $this->model->where('code', $code)->first();
  }
}
