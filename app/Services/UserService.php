<?php

namespace App\Services;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
  public function __construct(UserRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function register(array $data)
  {
    $data['password'] = Hash::make($data['password']);
    $user = $this->repository->create($data);

    // Assign default role (customer) or specific role if provided
    $role = $data['role'] ?? 'customer';
    $user->assignRole($role);

    return $user;
  }
}
