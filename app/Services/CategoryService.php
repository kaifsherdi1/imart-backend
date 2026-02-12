<?php

namespace App\Services;

use App\Repositories\CategoryRepositoryInterface;

class CategoryService extends BaseService
{
  public function __construct(CategoryRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function getCategoryTree()
  {
    return $this->repository->getTree();
  }
}
