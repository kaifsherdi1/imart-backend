<?php

namespace App\Http\Controllers\Api;

use App\Models\Profession;
use Illuminate\Http\Request;

class ProfessionController extends BaseController
{
  public function index()
  {
    $professions = Profession::all();
    return $this->successResponse($professions, 'Professions retrieved successfully');
  }
}
