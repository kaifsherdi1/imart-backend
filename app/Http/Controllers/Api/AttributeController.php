<?php

namespace App\Http\Controllers\Api;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Services\AttributeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class AttributeController extends BaseController
{
  protected $attributeService;

  public function __construct(AttributeService $attributeService)
  {
    $this->attributeService = $attributeService;
  }

  /**
   * @OA\Get(
   *     path="/api/v1/attributes",
   *     operationId="getAttributes",
   *     tags={"Attributes"},
   *     summary="Get all attributes",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function index()
  {
    return $this->successResponse(Attribute::with('values')->get());
  }

  /**
   * @OA\Post(
   *     path="/api/v1/attributes",
   *     operationId="storeAttribute",
   *     tags={"Attributes"},
   *     summary="Create a new attribute",
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"name"},
   *             @OA\Property(property="name", type="string", example="Color"),
   *             @OA\Property(property="slug", type="string", example="color")
   *         )
   *     ),
   *     @OA\Response(response=201, description="Attribute created")
   * )
   */
  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max:255',
      'slug' => 'nullable|string|max:255|unique:attributes,slug',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    return $this->successResponse($this->attributeService->create($request->all()), 'Attribute created', Response::HTTP_CREATED);
  }

  /**
   * @OA\Post(
   *     path="/api/v1/attributes/{id}/values",
   *     operationId="storeAttributeValue",
   *     tags={"Attributes"},
   *     summary="Add a value to an attribute",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\RequestBody(
   *         required=true,
   *         @OA\JsonContent(
   *             required={"value"},
   *             @OA\Property(property="value", type="string", example="Red")
   *         )
   *     ),
   *     @OA\Response(response=201, description="Value added")
   * )
   */
  public function storeValue(Request $request, $id)
  {
    $attribute = Attribute::findOrFail($id);

    $validator = Validator::make($request->all(), [
      'value' => 'required|string|max:255',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    $value = $attribute->values()->create($request->all());
    return $this->successResponse($value, 'Attribute value added', Response::HTTP_CREATED);
  }

  /**
   * @OA\Delete(
   *     path="/api/v1/attributes/{id}",
   *     operationId="deleteAttribute",
   *     tags={"Attributes"},
   *     summary="Delete attribute",
   *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
   *     @OA\Response(response=200, description="Deleted")
   * )
   */
  public function destroy($id)
  {
    return $this->attributeService->delete($id)
      ? $this->successResponse(null, 'Attribute deleted')
      : $this->errorResponse('Attribute not found', 404);
  }
}
