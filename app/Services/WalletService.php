<?php

namespace App\Services;

use App\Repositories\WalletRepositoryInterface;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService extends BaseService
{
  public function __construct(WalletRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function getBalance($userId)
  {
    $wallet = $this->getOrCreateWallet($userId);
    return $wallet->balance;
  }

  public function credit($userId, $amount, $description = null, $reference = null)
  {
    return DB::transaction(function () use ($userId, $amount, $description, $reference) {
      $wallet = $this->getOrCreateWallet($userId);
      $wallet->balance += $amount;
      $wallet->save();

      return $wallet->transactions()->create([
        'type' => 'credit',
        'amount' => $amount,
        'balance_after' => $wallet->balance,
        'description' => $description,
        'reference_id' => $reference ? $reference->id : null,
        'reference_type' => $reference ? get_class($reference) : null,
      ]);
    });
  }

  public function debit($userId, $amount, $description = null, $reference = null)
  {
    return DB::transaction(function () use ($userId, $amount, $description, $reference) {
      $wallet = $this->getOrCreateWallet($userId);

      if ($wallet->balance < $amount) {
        throw new Exception('Insufficient wallet balance');
      }

      $wallet->balance -= $amount;
      $wallet->save();

      return $wallet->transactions()->create([
        'type' => 'debit',
        'amount' => $amount,
        'balance_after' => $wallet->balance,
        'description' => $description,
        'reference_id' => $reference ? $reference->id : null,
        'reference_type' => $reference ? get_class($reference) : null,
      ]);
    });
  }

  protected function getOrCreateWallet($userId)
  {
    $wallet = $this->repository->findByUserId($userId);

    if (!$wallet) {
      $wallet = $this->repository->create([
        'user_id' => $userId,
        'balance' => 0,
        'currency' => 'INR',
        'status' => true,
      ]);
    }

    return $wallet;
  }

  public function getTransactions($userId)
  {
    $wallet = $this->getOrCreateWallet($userId);
    return $wallet->transactions()->latest()->get();
  }
}
