<?php

namespace App\Services;

use App\Repositories\ComboRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ComboService extends BaseService
{
  public function __construct(ComboRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function createCombo($data)
  {
    return DB::transaction(function () use ($data) {
      $combo = $this->repository->create($data);

      if (isset($data['items'])) {
        foreach ($data['items'] as $item) {
          $combo->items()->create($item);
        }
      }

      return $combo->load('products');
    });
  }

  public function updateCombo($id, $data)
  {
    return DB::transaction(function () use ($id, $data) {
      $combo = $this->repository->update($id, $data);

      if (isset($data['items'])) {
        $combo->items()->delete();
        foreach ($data['items'] as $item) {
          $combo->items()->create($item);
        }
      }

      return $combo->load('products');
    });
  }
}
