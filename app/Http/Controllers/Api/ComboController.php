<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\ComboService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class ComboController extends BaseController
{
  protected $service;

  public function __construct(ComboService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/combos",
   *     operationId="getCombos",
   *     tags={"Product Modules"},
   *     summary="List all product combos",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v2/combos",
   *     operationId="storeCombo",
   *     tags={"Product Modules"},
   *     summary="Create a new product combo",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"name", "price", "items"},
   *             @OA\Property(property="name", type="string", example="Summer Special Bundle"),
   *             @OA\Property(property="description", type="string"),
   *             @OA\Property(property="price", type="number", format="float", example=1999.00),
   *             @OA\Property(property="items", type="array", @OA\Items(
   *                 @OA\Property(property="product_id", type="integer", example=1),
   *                 @OA\Property(property="quantity", type="integer", example=2)
   *             ))
   *         )
   *     ),
   *     @OA\Response(response=201, description="Combo created successfully")
   * )
   */
  public function store(Request $request)
  {
    $combo = $this->service->createCombo($request->all());
    return $this->successResponse($combo, 'Combo created successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Get(
   *     path="/api/v2/combos/{id}",
   *     operationId="getCombo",
   *     tags={"Product Modules"},
   *     summary="Get combo details",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function show($id)
  {
    return $this->successResponse($this->service->getById($id)->load('items.product'));
  }

  /**
   * @OA\Put(
   *     path="/api/v2/combos/{id}",
   *     operationId="updateCombo",
   *     tags={"Product Modules"},
   *     summary="Update a product combo",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Combo updated successfully")
   * )
   */
  public function update($id, Request $request)
  {
    $combo = $this->service->updateCombo($id, $request->all());
    return $this->successResponse($combo, 'Combo updated successfully');
  }

  /**
   * @OA\Delete(
   *     path="/api/v2/combos/{id}",
   *     operationId="deleteCombo",
   *     tags={"Product Modules"},
   *     summary="Soft delete a combo",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Combo deleted successfully")
   * )
   */
  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'Combo deleted successfully');
  }
}
