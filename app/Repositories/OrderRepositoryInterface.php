<?php

namespace App\Repositories;

interface OrderRepositoryInterface extends BaseRepositoryInterface
{
  public function findByOrderNumber(string $orderNumber);
  public function getLatestOrders(int $limit = 10);
}
