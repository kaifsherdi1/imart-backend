<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\CityService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class CityController extends BaseController
{
  protected $service;

  public function __construct(CityService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/cities",
   *     operationId="getCities",
   *     tags={"Location Hierarchy"},
   *     summary="List all cities",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v2/locations/cities",
   *     operationId="storeCity",
   *     tags={"Location Hierarchy"},
   *     summary="Create a new city",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"district_id", "name"},
   *             @OA\Property(property="district_id", type="integer", example=1),
   *             @OA\Property(property="name", type="string", example="Pune City"),
   *             @OA\Property(property="pincode", type="string", example="411001")
   *         )
   *     ),
   *     @OA\Response(response=201, description="City created successfully")
   * )
   */
  public function store(Request $request)
  {
    $city = $this->service->create($request->all());
    return $this->successResponse($city, 'City created successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/cities/{id}",
   *     operationId="getCity",
   *     tags={"Location Hierarchy"},
   *     summary="Get city details",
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
   *     path="/api/v2/locations/cities/{id}",
   *     operationId="updateCity",
   *     tags={"Location Hierarchy"},
   *     summary="Update city details",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="City updated successfully")
   * )
   */
  public function update(Request $request, $id)
  {
    $city = $this->service->update($id, $request->all());
    return $this->successResponse($city, 'City updated successfully');
  }

  /**
   * @OA\Delete(
   *     path="/api/v2/locations/cities/{id}",
   *     operationId="deleteCity",
   *     tags={"Location Hierarchy"},
   *     summary="Delete a city",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="City deleted successfully")
   * )
   */
  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'City deleted successfully');
  }

  public function getALLPaginated(Request $request)
  {
    return $this->paginatedResponse($this->service->paginate($request->get('per_page', 15)));
  }
}
