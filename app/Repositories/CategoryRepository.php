<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
  public function __construct(Category $model)
  {
    parent::__construct($model);
  }

  public function getTree(): Collection
  {
    return $this->model->with('children')->whereNull('parent_id')->get();
  }
}
