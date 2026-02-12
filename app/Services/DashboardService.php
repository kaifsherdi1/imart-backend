<?php

namespace App\Services;

use App\Repositories\OrderRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DashboardService
{
  protected $orderRepo;
  protected $productRepo;
  protected $userRepo;

  public function __construct(
    OrderRepositoryInterface $orderRepo,
    ProductRepositoryInterface $productRepo,
    UserRepositoryInterface $userRepo
    )
  {
    $this->orderRepo = $orderRepo;
    $this->productRepo = $productRepo;
    $this->userRepo = $userRepo;
  }

  public function getAdminStats()
  {
    return [
      'total_revenue' => DB::table('orders')->where('status', 'delivered')->sum('total_amount'),
      'total_orders' => DB::table('orders')->count(),
      'total_customers' => DB::table('users')->role('Customer')->count(),
      'total_distributors' => DB::table('users')->role('Distributor')->count(),
      'recent_orders' => $this->orderRepo->getAll()->take(5),
      'low_stock_products' => DB::table('products')->where('stock_quantity', '<=', 10)->get(),
    ];
  }

  public function getDistributorStats($userId)
  {
    return [
      'my_orders_count' => DB::table('orders')->where('user_id', $userId)->count(),
      'total_spent' => DB::table('orders')->where('user_id', $userId)->where('status', 'delivered')->sum('total_amount'),
      'wallet_balance' => DB::table('wallets')->where('user_id', $userId)->value('balance') ?? 0,
      'recent_payouts' => DB::table('payout_requests')->where('user_id', $userId)->latest()->take(5)->get(),
    ];
  }

  public function getAccountantStats()
  {
    return [
      'pending_payouts_count' => DB::table('payout_requests')->where('status', 'pending')->count(),
      'total_payout_amount' => DB::table('payout_requests')->where('status', 'approved')->sum('amount'),
      'transaction_volume' => DB::table('wallet_transactions')->sum('amount'),
    ];
  }

  public function getOperatorStats()
  {
    return [
      'pending_orders' => DB::table('orders')->where('status', 'pending')->count(),
      'processing_orders' => DB::table('orders')->where('status', 'processing')->count(),
      'latest_reviews' => DB::table('reviews')->where('status', 'pending')->latest()->take(5)->get(),
    ];
  }
}
