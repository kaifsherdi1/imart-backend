<?php

namespace App\Repositories;

use App\Models\State;

class StateRepository extends BaseRepository implements StateRepositoryInterface
{
  public function __construct(State $model)
  {
    parent::__construct($model);
  }
}
