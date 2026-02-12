<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class BaseController extends Controller
{
  protected function successResponse($data, $message = null, $code = Response::HTTP_OK): JsonResponse
  {
    return response()->json([
      'success' => true,
      'status' => 'Success',
      'message' => $message,
      'data' => $data
    ], $code);
  }

  protected function errorResponse($message, $code, $errors = null): JsonResponse
  {
    return response()->json([
      'success' => false,
      'status' => 'Error',
      'message' => $message,
      'errors' => $errors
    ], $code);
  }

  protected function paginatedResponse($paginated)
  {
    return response()->json([
      'status' => 'Success',
      'data' => $paginated->items(),
      'meta' => [
        'current_page' => $paginated->currentPage(),
        'last_page' => $paginated->lastPage(),
        'per_page' => $paginated->perPage(),
        'total' => $paginated->total(),
      ]
    ]);
  }
}
