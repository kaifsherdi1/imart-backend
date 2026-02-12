<?php

namespace App\Repositories;

use App\Models\Combo;

class ComboRepository extends BaseRepository implements ComboRepositoryInterface
{
  public function __construct(Combo $model)
  {
    parent::__construct($model);
  }
}
