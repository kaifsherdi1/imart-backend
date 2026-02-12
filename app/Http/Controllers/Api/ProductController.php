<?php

namespace App\Http\Controllers\Api;

use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class ProductController extends BaseController
{
  protected $service;

  public function __construct(ProductService $service)
  {
    $this->service = $service;
  }

  public function index(Request $request)
  {
    $filters = $request->only(['category_id', 'brand_id', 'min_price', 'max_price', 'search', 'status', 'unit_id']);
    return $this->paginatedResponse($this->service->getPaginatedProducts($filters));
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max:255',
      'category_id' => 'required|exists:categories,id',
      'brand_id' => 'nullable|exists:brands,id',
      'unit_id' => 'nullable|exists:units,id',
      'price' => 'required|numeric|min:0',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    return $this->successResponse($this->service->create($request->all()), 'Product created', Response::HTTP_CREATED);
  }

  public function show($id)
  {
    $product = $this->service->getById($id);
    return $product ? $this->successResponse($product->load(['category', 'brand', 'images', 'unit'])) : $this->errorResponse('Product not found', 404);
  }

  public function update(Request $request, $id)
  {
    $this->service->update($id, $request->all());
    return $this->successResponse($this->service->getById($id)->load('unit'), 'Product updated');
  }

  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'Product deleted');
  }

  public function restore($id)
  {
    return $this->service->restore($id) ? $this->successResponse(null, 'Product restored') : $this->errorResponse('Product not found or not deleted', 404);
  }

  public function forceDelete($id)
  {
    return $this->service->forceDelete($id) ? $this->successResponse(null, 'Product permanently deleted') : $this->errorResponse('Product not found', 404);
  }

  public function bulkDelete(Request $request)
  {
    $this->service->bulkDelete($request->ids);
    return $this->successResponse(null, 'Products deleted successfully');
  }

  public function uploadImages(Request $request, $id)
  {
    $request->validate(['images.*' => 'required|image']);
    return $this->successResponse($this->service->uploadImages($id, $request->file('images')), 'Images uploaded');
  }

  public function getProductsBycategoryID(Request $request)
  {
    $filters = ['category_id' => $request->get('category_id')];
    return $this->paginatedResponse($this->service->getPaginatedProducts($filters));
  }

  public function getALLPaginated(Request $request)
  {
    return $this->index($request);
  }
}
