<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
  public function __construct(Order $model)
  {
    parent::__construct($model);
  }

  public function findByOrderNumber(string $orderNumber)
  {
    return $this->model->where('order_number', $orderNumber)->first();
  }

  public function getLatestOrders(int $limit = 10)
  {
    return $this->model->latest()->limit($limit)->get();
  }
}
