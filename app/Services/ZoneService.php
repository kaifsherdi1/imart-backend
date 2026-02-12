<?php

namespace App\Services;

use App\Repositories\ZoneRepositoryInterface;

class ZoneService extends BaseService
{
  public function __construct(ZoneRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }
}
