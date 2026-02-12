<?php

namespace App\Services;

use App\Repositories\UnitRepositoryInterface;

class UnitService extends BaseService
{
  public function __construct(UnitRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }
}
