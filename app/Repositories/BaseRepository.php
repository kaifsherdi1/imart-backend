<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
  protected $model;

  public function __construct(Model $model)
  {
    $this->model = $model;
  }

  public function all(): Collection
  {
    return $this->model->all();
  }

  public function find(int $id): ?Model
  {
    return $this->model->find($id);
  }

  public function findWithTrashed(int $id): ?Model
  {
    return $this->model->withTrashed()->find($id);
  }

  public function create(array $attributes): Model
  {
    return $this->model->create($attributes);
  }

  public function update(int $id, array $attributes): bool
  {
    $model = $this->find($id);
    if ($model) {
      return $model->update($attributes);
    }
    return false;
  }

  public function delete(int $id): bool
  {
    $model = $this->find($id);
    if ($model) {
      return $model->delete();
    }
    return false;
  }

  public function restore(int $id): bool
  {
    $model = $this->findWithTrashed($id);
    if ($model && method_exists($model, 'restore')) {
      return $model->restore();
    }
    return false;
  }

  public function forceDelete(int $id): bool
  {
    $model = $this->findWithTrashed($id);
    if ($model) {
      return $model->forceDelete();
    }
    return false;
  }

  public function bulkDelete(array $ids): bool
  {
    return $this->model->whereIn('id', $ids)->delete() > 0;
  }

  public function bulkRestore(array $ids): bool
  {
    if (method_exists($this->model, 'restore')) {
      return $this->model->withTrashed()->whereIn('id', $ids)->restore() > 0;
    }
    return false;
  }

  public function bulkForceDelete(array $ids): bool
  {
    return $this->model->withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
  }

  public function paginate(int $perPage = 15)
  {
    return $this->model->paginate($perPage);
  }
}
