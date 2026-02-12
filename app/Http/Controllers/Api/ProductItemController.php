<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ProductItemController extends BaseController
{
  public function index()
  {
    return $this->successResponse([], 'Product items list (Stub)');
  }
}
