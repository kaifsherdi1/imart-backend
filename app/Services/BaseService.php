<?php

namespace App\Services;

use App\Repositories\BaseRepositoryInterface;

abstract class BaseService
{
  protected $repository;

  public function __construct(BaseRepositoryInterface $repository)
  {
    $this->repository = $repository;
  }

  public function getAll()
  {
    return $this->repository->all();
  }

  public function getById(int $id)
  {
    return $this->repository->find($id);
  }

  public function create(array $data)
  {
    return $this->repository->create($data);
  }

  public function update(int $id, array $data)
  {
    return $this->repository->update($id, $data);
  }

  public function delete(int $id)
  {
    return $this->repository->delete($id);
  }

  public function restore(int $id)
  {
    return $this->repository->restore($id);
  }

  public function forceDelete(int $id)
  {
    return $this->repository->forceDelete($id);
  }

  public function bulkDelete(array $ids)
  {
    return $this->repository->bulkDelete($ids);
  }

  public function bulkRestore(array $ids)
  {
    return $this->repository->bulkRestore($ids);
  }

  public function bulkForceDelete(array $ids)
  {
    return $this->repository->bulkForceDelete($ids);
  }

  public function paginate(int $perPage = 15)
  {
    return $this->repository->paginate($perPage);
  }
}
