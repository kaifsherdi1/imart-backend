<?php

namespace App\Http\Controllers\Api;

use App\Models\ComboCategory;
use Illuminate\Http\Request;

class ComboCategoryController extends BaseController
{
  public function getALLPaginated(Request $request)
  {
    $perPage = $request->get('per_page', 15);
    $categories = ComboCategory::paginate($perPage);
    return $this->paginatedResponse($categories);
  }
}
