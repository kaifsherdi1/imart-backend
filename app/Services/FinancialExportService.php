<?php

namespace App\Services;

use App\Repositories\OrderRepositoryInterface;
use App\Repositories\PayoutRequestRepositoryInterface;
use App\Repositories\WalletRepositoryInterface;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FinancialExportService
{
  protected $orderRepo;
  protected $payoutRepo;
  protected $walletRepo;

  public function __construct(
    OrderRepositoryInterface $orderRepo,
    PayoutRequestRepositoryInterface $payoutRepo,
    WalletRepositoryInterface $walletRepo
    )
  {
    $this->orderRepo = $orderRepo;
    $this->payoutRepo = $payoutRepo;
    $this->walletRepo = $walletRepo;
  }

  public function exportPayoutsToExcel($userId = null)
  {
    $payouts = $userId ? $this->payoutRepo->findByUserId($userId) : $this->payoutRepo->all();

    Log::info("Exporting " . count($payouts) . " payouts to Excel");
    return ['message' => 'Excel export generated (Mock)', 'count' => count($payouts)];
  }

  public function generateWalletLedgerPdf($userId)
  {
    $wallet = $this->walletRepo->findByUserId($userId);
    $transactions = $wallet ? $wallet->transactions()->latest()->get() : [];

    Log::info("Generating PDF ledger for User $userId with " . count($transactions) . " transactions");
    return ['message' => 'PDF Ledger generated (Mock)', 'count' => count($transactions)];
  }

  public function exportRevenueReport($startDate, $endDate)
  {
    $orders = $this->orderRepo->all()->whereBetween('created_at', [$startDate, $endDate]);

    Log::info("Generating Revenue report from $startDate to $endDate");
    return [
      'total_orders' => count($orders),
      'total_revenue' => $orders->sum('total_amount'),
      'status' => 'Report Generated'
    ];
  }
}
