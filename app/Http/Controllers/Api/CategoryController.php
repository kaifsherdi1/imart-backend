<?php

namespace App\Http\Controllers\Api;

use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class CategoryController extends BaseController
{
  protected $service;

  public function __construct(CategoryService $service)
  {
    $this->service = $service;
  }

  public function index()
  {
    return $this->successResponse($this->service->getAll());
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max:255',
      'parent_id' => 'nullable|exists:categories,id',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    return $this->successResponse($this->service->create($request->all()), 'Category created', Response::HTTP_CREATED);
  }

  public function show($id)
  {
    $category = $this->service->getById($id);
    return $category ? $this->successResponse($category) : $this->errorResponse('Category not found', 404);
  }

  public function update(Request $request, $id)
  {
    $this->service->update($id, $request->all());
    return $this->successResponse($this->service->getById($id), 'Category updated');
  }

  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'Category deleted');
  }

  public function getALLPaginated(Request $request)
  {
    return $this->paginatedResponse($this->service->paginate($request->get('per_page', 15)));
  }


  public function getTree()
  {
    return $this->successResponse($this->service->getCategoryTree());
  }

  public function updatecategory(Request $request, $id)
  {
    return $this->update($request, $id);
  }
}
