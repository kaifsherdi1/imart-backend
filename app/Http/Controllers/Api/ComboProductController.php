<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ComboProductController extends BaseController
{
  public function getALLPaginated(Request $request)
  {
    return $this->successResponse([], 'Paginated Combo Products (Stub)');
  }
}
