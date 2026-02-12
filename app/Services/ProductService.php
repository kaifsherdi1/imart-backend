<?php

namespace App\Services;

use App\Repositories\ProductRepositoryInterface;

class ProductService extends BaseService
{
  public function __construct(ProductRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function getPaginatedProducts(array $filters)
  {
    return $this->repository->getFiltered($filters);
  }

  public function uploadImages(int $id, array $files)
  {
    $product = $this->getById($id);
    if (!$product)
      return false;

    foreach ($files as $index => $file) {
      $path = $file->store('products', 'public');
      $product->images()->create([
        'image_path' => $path,
        'is_primary' => $index === 0 && $product->images()->count() === 0,
        'sort_order' => $product->images()->count() + $index,
      ]);
    }

    return true;
  }
}
