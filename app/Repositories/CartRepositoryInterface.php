<?php

namespace App\Repositories;

interface CartRepositoryInterface extends BaseRepositoryInterface
{
  public function findByUserId(int $userId);
  public function findBySessionId(string $sessionId);
}
