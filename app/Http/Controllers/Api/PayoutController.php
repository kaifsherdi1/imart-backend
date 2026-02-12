<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\PayoutService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class PayoutController extends BaseController
{
  protected $service;

  public function __construct(PayoutService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Post(
   *     path="/api/v2/payouts/bank-accounts",
   *     operationId="storeBankAccount",
   *     tags={"Financial Systems"},
   *     summary="Link a new bank account",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"bank_name", "account_number", "ifsc_code", "account_holder_name"},
   *             @OA\Property(property="bank_name", type="string", example="HDFC Bank"),
   *             @OA\Property(property="account_number", type="string", example="123456789"),
   *             @OA\Property(property="ifsc_code", type="string", example="HDFC0001234"),
   *             @OA\Property(property="account_holder_name", type="string", example="John Doe")
   *         )
   *     ),
   *     @OA\Response(response=201, description="Bank account added successfully")
   * )
   */
  public function storeBankAccount(Request $request)
  {
    $bank = $this->service->addBankAccount($request->user()->id, $request->all());
    return $this->successResponse($bank, 'Bank account linked successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Post(
   *     path="/api/v2/payouts/request",
   *     operationId="requestPayout",
   *     tags={"Financial Systems"},
   *     summary="Submit a new payout request",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"bank_account_id", "amount"},
   *             @OA\Property(property="bank_account_id", type="integer", example=1),
   *             @OA\Property(property="amount", type="number", format="float", example=500.00)
   *         )
   *     ),
   *     @OA\Response(response=201, description="Payout request submitted")
   * )
   */
  public function requestPayout(Request $request)
  {
    $payout = $this->service->createPayoutRequest($request->user()->id, $request->all());
    return $this->successResponse($payout, 'Payout request submitted successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Post(
   *     path="/api/v2/payouts/{id}/approve",
   *     operationId="approvePayout",
   *     tags={"Financial Systems"},
   *     summary="Approve a pending payout (Accountant/Admin only)",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Payout approved")
   * )
   */
  public function approve($id, Request $request)
  {
    $payout = $this->service->approvePayout($id, $request->remarks);
    return $this->successResponse($payout, 'Payout approved and scheduled for processing');
  }
}
