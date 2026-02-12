<?php

namespace App\Services;

use App\Repositories\BrandRepositoryInterface;

class BrandService extends BaseService
{
    public function __construct(BrandRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
