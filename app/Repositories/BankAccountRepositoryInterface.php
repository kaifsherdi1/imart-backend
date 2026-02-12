<?php

namespace App\Repositories;

interface BankAccountRepositoryInterface extends BaseRepositoryInterface
{
  public function getById($id);
  public function findByUserId($userId);
}
