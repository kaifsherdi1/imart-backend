<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ProfessionController extends BaseController
{
  public function index()
  {
    return $this->successResponse([], 'Professions list (Placeholder)');
  }
}
