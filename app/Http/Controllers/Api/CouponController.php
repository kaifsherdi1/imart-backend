<?php

namespace App\Http\Controllers\Api;

use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class CouponController extends BaseController
{
  protected $couponService;

  public function __construct(CouponService $couponService)
  {
    $this->couponService = $couponService;
  }

  /**
   * @OA\Get(
   *     path="/api/v1/coupons",
   *     operationId="getCoupons",
   *     tags={"Coupons"},
   *     summary="Get all coupons",
   *     security={{ "bearerAuth": {} }},
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->couponService->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v1/coupons",
   *     operationId="storeCoupon",
   *     tags={"Coupons"},
   *     summary="Create a new coupon",
   *     security={{ "bearerAuth": {} }},
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"code", "type", "value"},
   *             @OA\Property(property="code", type="string", example="SAVE20"),
   *             @OA\Property(property="type", type="string", example="percentage"),
   *             @OA\Property(property="value", type="number", example=20),
   *             @OA\Property(property="start_date", type="string", format="date"),
   *             @OA\Property(property="end_date", type="string", format="date"),
   *             @OA\Property(property="status", type="boolean")
   *         )
   *     ),
   *     @OA\Response(response=201, description="Coupon created")
   * )
   */
  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'code' => 'required|string|unique:coupons,code',
      'type' => 'required|in:fixed,percentage',
      'value' => 'required|numeric|min:0',
      'start_date' => 'nullable|date',
      'end_date' => 'nullable|date|after_or_equal:start_date',
      'status' => 'boolean',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    return $this->successResponse($this->couponService->create($request->all()), 'Coupon created', Response::HTTP_CREATED);
  }

  /**
   * @OA\Get(
   *     path="/api/v1/coupons/{id}",
   *     operationId="getCoupon",
   *     tags={"Coupons"},
   *     summary="Get coupon details",
   *     security={{ "bearerAuth": {} }},
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Successful")
   * )
   */
  public function show($id)
  {
    $coupon = $this->couponService->getById($id);
    return $coupon ? $this->successResponse($coupon) : $this->errorResponse('Coupon not found', 404);
  }

  /**
   * @OA\Put(
   *     path="/api/v1/coupons/{id}",
   *     operationId="updateCoupon",
   *     tags={"Coupons"},
   *     summary="Update coupon",
   *     security={{ "bearerAuth": {} }},
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\RequestBody(required=true, @OA\JsonContent()),
   *     @OA\Response(response=200, description="Updated")
   * )
   */
  public function update(Request $request, $id)
  {
    $validator = Validator::make($request->all(), [
      'code' => 'sometimes|required|string|unique:coupons,code,' . $id,
      'type' => 'sometimes|required|in:fixed,percentage',
      'value' => 'sometimes|required|numeric|min:0',
      'status' => 'boolean',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    return $this->couponService->update($id, $request->all())
      ? $this->successResponse($this->couponService->getById($id), 'Coupon updated')
      : $this->errorResponse('Coupon not found', 404);
  }

  /**
   * @OA\Delete(
   *     path="/api/v1/coupons/{id}",
   *     operationId="deleteCoupon",
   *     tags={"Coupons"},
   *     summary="Delete coupon",
   *     security={{ "bearerAuth": {} }},
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Deleted")
   * )
   */
  public function destroy($id)
  {
    return $this->couponService->delete($id)
      ? $this->successResponse(null, 'Coupon deleted')
      : $this->errorResponse('Coupon not found', 404);
  }

  /**
   * @OA\Post(
   *     path="/api/v1/coupons/bulk-delete",
   *     operationId="bulkDeleteCoupons",
   *     tags={"Coupons"},
   *     summary="Bulk delete coupons",
   *     security={{ "bearerAuth": {} }},
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             @OA\Property(property="ids", type="array", @OA\Items(type="integer"))
   *         )
   *     ),
   *     @OA\Response(response=200, description="Bulk deleted")
   * )
   */
  public function bulkDelete(Request $request)
  {
    $this->couponService->bulkDelete($request->ids);
    return $this->successResponse(null, 'Coupons deleted successfully');
  }
}
