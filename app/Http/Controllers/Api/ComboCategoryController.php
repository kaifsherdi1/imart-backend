<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ComboCategoryController extends BaseController
{
  public function getALLPaginated(Request $request)
  {
    return $this->successResponse([], 'Paginated Combo Categories (Stub)');
  }
}
