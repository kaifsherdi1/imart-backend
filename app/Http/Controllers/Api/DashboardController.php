<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\DashboardService;
use App\Services\FinancialExportService;
use Illuminate\Http\Request;

use OpenApi\Attributes as OA;

class DashboardController extends BaseController
{
  protected $service;

  public function __construct(DashboardService $service)
  {
    $this->service = $service;
  }

  /**
   * @OA\Get(
   *     path="/api/v2/dashboard/admin",
   *     operationId="adminDashboard",
   *     tags={"Dashboard"},
   *     summary="Get Admin dashboard statistics",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function admin()
  {
    return $this->successResponse($this->service->getAdminStats());
  }

  /**
   * @OA\Get(
   *     path="/api/v2/dashboard/distributor",
   *     operationId="distributorDashboard",
   *     tags={"Dashboard"},
   *     summary="Get Distributor dashboard statistics",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function distributor(Request $request)
  {
    return $this->successResponse($this->service->getDistributorStats($request->user()->id));
  }

  /**
   * @OA\Get(
   *     path="/api/v2/dashboard/accountant",
   *     operationId="accountantDashboard",
   *     tags={"Dashboard"},
   *     summary="Get Accountant dashboard statistics",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function accountant()
  {
    return $this->successResponse($this->service->getAccountantStats());
  }

  /**
   * @OA\Get(
   *     path="/api/v2/dashboard/operator",
   *     operationId="operatorDashboard",
   *     tags={"Dashboard"},
   *     summary="Get Operator dashboard statistics",
   *     @OA\Response(response=200, description="Successful operation")
   * )
   */
  public function operator()
  {
    return $this->successResponse($this->service->getOperatorStats());
  }
}
