<?php

namespace App\Http\Controllers\Api;

use App\Models\Payment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PaymentController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v1/payments",
     *     operationId="getPayments",
     *     tags={"Billing"},
     *     summary="Get user payment history",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function index(Request $request)
    {
        $payments = Payment::whereHas('order', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->latest()->get();

        return $this->successResponse($payments, 'Payment history retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/payments/{id}",
     *     operationId="getPayment",
     *     tags={"Billing"},
     *     summary="Get specific payment details",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=404, description="Payment not found")
     * )
     */
    public function show($id, Request $request)
    {
        $payment = Payment::where('id', $id)->whereHas('order', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->first();

        if (!$payment) {
            return $this->errorResponse('Payment not found', 404);
        }

        return $this->successResponse($payment);
    }
}
