<?php

namespace App\Services;

use App\Repositories\OrderRepositoryInterface;
use App\Jobs\ProcessOrder;
use App\Notifications\OrderPlacedNotification;


class OrderService extends BaseService
{
  public function __construct(OrderRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function placeOrder(array $data)
  {
    $order = $this->repository->create($data);

    // Notify user
    $order->user->notify(new OrderPlacedNotification($order));

    // Dispatch background processing
    ProcessOrder::dispatch($order);

    return $order;
  }


  public function updateStatus(int $id, string $status)
  {
    return $this->repository->update($id, ['status' => $status]);
  }
}
