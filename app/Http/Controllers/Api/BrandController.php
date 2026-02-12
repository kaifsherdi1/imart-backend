<?php

namespace App\Http\Controllers\Api;

use App\Models\Brand;
use App\Services\BrandService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class BrandController extends BaseController
{
    protected $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
    }

    public function index()
    {
        return $this->successResponse($this->brandService->getAll());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:brands,name',
            'status' => 'boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
        }

        return $this->successResponse($this->brandService->create($request->all()), 'Brand created', Response::HTTP_CREATED);
    }

    public function show($id)
    {
        $brand = $this->brandService->getById($id);
        return $brand ? $this->successResponse($brand) : $this->errorResponse('Brand not found', 404);
    }

    public function update(Request $request, $id)
    {
        $this->brandService->update($id, $request->all());
        return $this->successResponse($this->brandService->getById($id), 'Brand updated');
    }

    public function destroy($id)
    {
        $this->brandService->delete($id);
        return $this->successResponse(null, 'Brand deleted');
    }

    // Advanced CRUD
    public function restore($id)
    {
        return $this->brandService->restore($id) ? $this->successResponse(null, 'Brand restored') : $this->errorResponse('Brand not found', 404);
    }

    public function forceDelete($id)
    {
        return $this->brandService->forceDelete($id) ? $this->successResponse(null, 'Brand permanently deleted') : $this->errorResponse('Brand not found', 404);
    }

    public function bulkDelete(Request $request)
    {
        $this->brandService->bulkDelete($request->ids);
        return $this->successResponse(null, 'Brands deleted successfully');
    }

    public function bulkRestore(Request $request)
    {
        $this->brandService->bulkRestore($request->ids);
        return $this->successResponse(null, 'Brands restored successfully');
    }
}
