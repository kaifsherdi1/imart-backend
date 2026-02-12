<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\UnitService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class UnitController extends BaseController
{
  protected $service;

  public function __construct(UnitService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/units",
   *     operationId="getUnits",
   *     tags={"Product Modules"},
   *     summary="List all inventory units",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v2/units",
   *     operationId="storeUnit",
   *     tags={"Product Modules"},
   *     summary="Create a new inventory unit",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"name", "short_name"},
   *             @OA\Property(property="name", type="string", example="Box"),
   *             @OA\Property(property="short_name", type="string", example="bx")
   *         )
   *     ),
   *     @OA\Response(response=201, description="Unit created successfully")
   * )
   */
  public function store(Request $request)
  {
    $unit = $this->service->create($request->all());
    return $this->successResponse($unit, 'Unit created successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Delete(
   *     path="/api/v2/units/{id}",
   *     operationId="deleteUnit",
   *     tags={"Product Modules"},
   *     summary="Delete a unit",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Unit deleted successfully")
   * )
   */
  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'Unit deleted successfully');
  }
}
