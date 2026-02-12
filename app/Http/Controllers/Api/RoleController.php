<?php

namespace App\Http\Controllers\Api;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class RoleController extends BaseController
{
  public function getAllRoles()
  {
    return $this->successResponse(Role::all(), 'All roles retrieved');
  }
}
