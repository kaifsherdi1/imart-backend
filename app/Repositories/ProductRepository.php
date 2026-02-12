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
    $version = \Illuminate\Support\Facades\Cache::rememberForever('products_cache_version', fn() => time());
    $cacheKey = "products_v{$version}_filtered_" . md5(json_encode($filters));

    return \Illuminate\Support\Facades\Cache::remember($cacheKey, 3600, function () use ($filters) {
      $query = $this->model->query()->with(['category', 'brand', 'images', 'attributes']);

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
        $search = $filters['search'];
        $query->where(function ($q) use ($search) {
              $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('sku', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
            }
            );
          }

          if (!empty($filters['attributes']) && is_array($filters['attributes'])) {
            foreach ($filters['attributes'] as $attributeId => $value) {
              $query->whereHas('attributes', function ($q) use ($attributeId, $value) {
                  $q->where('attribute_id', $attributeId);
                }
                );
              }
            }

            if (!empty($filters['status'])) {
              $query->where('status', $filters['status']);
            }

            $sortField = $filters['sort_by'] ?? 'created_at';
            $sortOrder = $filters['sort_order'] ?? 'desc';
            $query->orderBy($sortField, $sortOrder);

            return $query->paginate($filters['per_page'] ?? 15);
          });
  }
}
