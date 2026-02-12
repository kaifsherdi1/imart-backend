<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\ZoneService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class ZoneController extends BaseController
{
  protected $service;

  public function __construct(ZoneService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/zones",
   *     operationId="getZones",
   *     tags={"Location Hierarchy"},
   *     summary="List all zones",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v2/locations/zones",
   *     operationId="storeZone",
   *     tags={"Location Hierarchy"},
   *     summary="Create a new zone",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"name"},
   *             @OA\Property(property="name", type="string", example="North Zone"),
   *             @OA\Property(property="description", type="string", example="Covers Northern states")
   *         )
   *     ),
   *     @OA\Response(response=201, description="Zone created successfully")
   * )
   */
  public function store(Request $request)
  {
    $zone = $this->service->create($request->all());
    return $this->successResponse($zone, 'Zone created successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/zones/{id}",
   *     operationId="getZone",
   *     tags={"Location Hierarchy"},
   *     summary="Get zone details",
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
   *     path="/api/v2/locations/zones/{id}",
   *     operationId="updateZone",
   *     tags={"Location Hierarchy"},
   *     summary="Update zone details",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Zone updated successfully")
   * )
   */
  public function update(Request $request, $id)
  {
    $zone = $this->service->update($id, $request->all());
    return $this->successResponse($zone, 'Zone updated successfully');
  }

  /**
   * @OA\Delete(
   *     path="/api/v2/locations/zones/{id}",
   *     operationId="deleteZone",
   *     tags={"Location Hierarchy"},
   *     summary="Delete a zone",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Zone deleted successfully")
   * )
   */
  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'Zone deleted successfully');
  }

  /**
   * @OA\Post(
   *     path="/api/v2/locations/zones/{id}/cities",
   *     operationId="assignCitiesToZone",
   *     tags={"Location Hierarchy"},
   *     summary="Assign cities to a zone",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"city_ids"},
   *             @OA\Property(property="city_ids", type="array", @OA\Items(type="integer"))
   *         )
   *     ),
   *     @OA\Response(response=200, description="Cities assigned successfully")
   * )
   */
  public function assignCities(Request $request, $id)
  {
    $zone = $this->service->getById($id);
    $zone->cities()->sync($request->city_ids);
    return $this->successResponse($zone->load('cities'), 'Cities assigned to zone successfully');
  }

  public function getALLPaginated(Request $request)
  {
    return $this->paginatedResponse($this->service->paginate($request->get('per_page', 15)));
  }
}
