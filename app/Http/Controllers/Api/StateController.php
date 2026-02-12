<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\StateService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class StateController extends BaseController
{
  protected $service;

  public function __construct(StateService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/states",
   *     operationId="getStates",
   *     tags={"Location Hierarchy"},
   *     summary="List all states",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  /**
   * @OA\Post(
   *     path="/api/v2/locations/states",
   *     operationId="storeState",
   *     tags={"Location Hierarchy"},
   *     summary="Create a new state",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"name", "code"},
   *             @OA\Property(property="name", type="string", example="Maharashtra"),
   *             @OA\Property(property="code", type="string", example="MH")
   *         )
   *     ),
   *     @OA\Response(response=201, description="State created successfully")
   * )
   */
  public function store(Request $request)
  {
    $state = $this->service->create($request->all());
    return $this->successResponse($state, 'State created successfully', Response::HTTP_CREATED);
  }

  /**
   * @OA\Get(
   *     path="/api/v2/locations/states/{id}",
   *     operationId="getState",
   *     tags={"Location Hierarchy"},
   *     summary="Get state details",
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
   *     path="/api/v2/locations/states/{id}",
   *     operationId="updateState",
   *     tags={"Location Hierarchy"},
   *     summary="Update state details",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="State updated successfully")
   * )
   */
  public function update(Request $request, $id)
  {
    $state = $this->service->update($id, $request->all());
    return $this->successResponse($state, 'State updated successfully');
  }

  /**
   * @OA\Delete(
   *     path="/api/v2/locations/states/{id}",
   *     operationId="deleteState",
   *     tags={"Location Hierarchy"},
   *     summary="Delete a state",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="State deleted successfully")
   * )
   */
  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'State deleted successfully');
  }

  public function getALLPaginated(Request $request)
  {
    return $this->paginatedResponse($this->service->paginate($request->get('per_page', 15)));
  }
}
