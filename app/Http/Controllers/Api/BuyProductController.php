<?php

namespace App\Http\Controllers\Api;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BuyProductController extends BaseController
{
  protected $orderService;

  public function __construct(OrderService $orderService)
  {
    $this->orderService = $orderService;
  }

  public function BuyProduct(Request $request)
  {
    $data = $request->all();
    $data['user_id'] = auth()->id();

    // This is a wrapper around order placement in this context
    $order = $this->orderService->placeOrder($data);

    return $this->successResponse($order, 'Purchase successful', Response::HTTP_CREATED);
  }
}
