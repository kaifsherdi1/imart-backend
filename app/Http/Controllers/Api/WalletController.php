<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\WalletService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WalletController extends BaseController
{
  protected $service;

  public function __construct(WalletService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/wallet/balance",
   *     operationId="getWalletBalance",
   *     tags={"Financial Systems"},
   *     summary="Get current user wallet balance",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function balance(Request $request)
  {
    return $this->successResponse([
      'balance' => $this->service->getBalance($request->user()->id),
      'currency' => 'INR'
    ]);
  }

  /**
   * @OA\Get(
   *     path="/api/v2/wallet/transactions",
   *     operationId="getWalletTransactions",
   *     tags={"Financial Systems"},
   *     summary="Get user wallet transaction history",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function transactions(Request $request)
  {
    return $this->successResponse($this->service->getTransactions($request->user()->id));
  }
}
