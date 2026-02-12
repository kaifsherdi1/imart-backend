<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
  public function __construct(Product $model)
  {
    parent::__construct($model);
  }

  public function getFiltered(array $filters): LengthAwarePaginator
  {
    $query = $this->model->query()->with(['category', 'brand', 'images']);

    if (!empty($filters['category_id'])) {
      $query->where('category_id', $filters['category_id']);
    }

    if (!empty($filters['brand_id'])) {
      $query->where('brand_id', $filters['brand_id']);
    }

    if (!empty($filters['min_price'])) {
      $query->where('price', '>=', $filters['min_price']);
    }

    if (!empty($filters['max_price'])) {
      $query->where('price', '<=', $filters['max_price']);
    }

    if (!empty($filters['search'])) {
      $query->where('name', 'LIKE', '%' . $filters['search'] . '%');
    }

    if (!empty($filters['status'])) {
      $query->where('status', $filters['status']);
    }

    $sortField = $filters['sort_by'] ?? 'created_at';
    $sortOrder = $filters['sort_order'] ?? 'desc';
    $query->orderBy($sortField, $sortOrder);

    return $query->paginate($filters['per_page'] ?? 15);
  }
}
