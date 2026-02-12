<?php

namespace App\Services;

use App\Repositories\StateRepositoryInterface;

class StateService extends BaseService
{
  public function __construct(StateRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }
}
