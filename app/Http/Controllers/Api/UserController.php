<?php

namespace App\Http\Controllers\Api;

use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends BaseController
{
  protected $service;

  public function __construct(UserService $service)
  {
    $this->service = $service;
  }

  public function index(Request $request)
  {
    return $this->paginatedResponse($this->service->paginate($request->get('per_page', 15)));
  }

  public function show($id)
  {
    return $this->successResponse($this->service->getById($id));
  }

  public function update(Request $request, $id)
  {
    return $this->successResponse($this->service->update($id, $request->all()), 'User updated');
  }

  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'User deleted');
  }
}
