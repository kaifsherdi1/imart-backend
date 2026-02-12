<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
  public function all(): Collection;

  public function find(int $id): ?Model;
  public function findWithTrashed(int $id): ?Model;
  public function create(array $attributes): Model;
  public function update(int $id, array $attributes): bool;
  public function delete(int $id): bool;
  public function restore(int $id): bool;
  public function forceDelete(int $id): bool;
  public function bulkDelete(array $ids): bool;
  public function bulkRestore(array $ids): bool;
  public function bulkForceDelete(array $ids): bool;
  public function paginate(int $perPage = 15);
}
