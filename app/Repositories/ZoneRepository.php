<?php

namespace App\Repositories;

use App\Models\Zone;

class ZoneRepository extends BaseRepository implements ZoneRepositoryInterface
{
  public function __construct(Zone $model)
  {
    parent::__construct($model);
  }
}
