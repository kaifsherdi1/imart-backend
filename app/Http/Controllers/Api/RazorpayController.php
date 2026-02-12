<?php

namespace App\Http\Controllers\Api;

use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RazorpayController extends BaseController
{
  protected $service;

  public function __construct(RazorpayService $service)
  {
    $this->service = $service;
  }

  public function createOrder(Request $request)
  {
    $request->validate([
      'amount' => 'required|numeric|min:1',
      'receipt' => 'required|string',
    ]);

    $order = $this->service->createOrder(
      $request->amount,
      $request->receipt,
      $request->all()
    );

    return $this->successResponse($order, 'Razorpay order created');
  }

  public function verifyPayment(Request $request)
  {
    $verified = $this->service->verifySignature($request->all());

    if (!$verified) {
      return $this->errorResponse('Invalid signature', Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    return $this->successResponse(null, 'Payment verified');
  }
}
