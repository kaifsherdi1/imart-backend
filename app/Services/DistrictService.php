<?php

namespace App\Services;

use App\Repositories\DistrictRepositoryInterface;

class DistrictService extends BaseService
{
  public function __construct(DistrictRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }
}
