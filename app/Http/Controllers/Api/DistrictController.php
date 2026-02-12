<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\DistrictService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class DistrictController extends BaseController
{
  protected $service;

  public function __construct(DistrictService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/districts",
   *     operationId="getDistricts",
   *     tags={"Location Hierarchy"},
   *     summary="List all districts",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v2/locations/districts",
   *     operationId="storeDistrict",
   *     tags={"Location Hierarchy"},
   *     summary="Create a new district",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"state_id", "name"},
   *             @OA\Property(property="state_id", type="integer", example=1),
   *             @OA\Property(property="name", type="string", example="Pune")
   *         )
   *     ),
   *     @OA\Response(response=201, description="District created successfully")
   * )
   */
  public function store(Request $request)
  {
    $district = $this->service->create($request->all());
    return $this->successResponse($district, 'District created successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/districts/{id}",
   *     operationId="getDistrict",
   *     tags={"Location Hierarchy"},
   *     summary="Get district details",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function show($id)
  {
    return $this->successResponse($this->service->getById($id));
  }

  /**
   * @OA\Put(
   *     path="/api/v2/locations/districts/{id}",
   *     operationId="updateDistrict",
   *     tags={"Location Hierarchy"},
   *     summary="Update district details",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="District updated successfully")
   * )
   */
  public function update(Request $request, $id)
  {
    $district = $this->service->update($id, $request->all());
    return $this->successResponse($district, 'District updated successfully');
  }

  /**
   * @OA\Delete(
   *     path="/api/v2/locations/districts/{id}",
   *     operationId="deleteDistrict",
   *     tags={"Location Hierarchy"},
   *     summary="Delete a district",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="District deleted successfully")
   * )
   */
  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'District deleted successfully');
  }

  public function getALLPaginated(Request $request)
  {
    return $this->paginatedResponse($this->service->paginate($request->get('per_page', 15)));
  }
}
