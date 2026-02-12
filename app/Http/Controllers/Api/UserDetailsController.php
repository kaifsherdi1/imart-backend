<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class UserDetailsController extends BaseController
{
  public function show($id)
  {
    return $this->successResponse([], 'User details (Stub)');
  }
}
