<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends BaseController
{
  public function index()
  {
    return $this->successResponse(User::paginate(), 'Users list retrieved');
  }
}
