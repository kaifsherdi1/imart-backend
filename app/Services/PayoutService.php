<?php

namespace App\Services;

use App\Repositories\PayoutRequestRepositoryInterface;
use App\Repositories\BankAccountRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class PayoutService extends BaseService
{
  protected $bankRepo;

  public function __construct(
    PayoutRequestRepositoryInterface $repository,
    BankAccountRepositoryInterface $bankRepo
    )
  {
    parent::__construct($repository);
    $this->bankRepo = $bankRepo;
  }

  public function createPayoutRequest($userId, $data)
  {
    $bankAccount = $this->bankRepo->getById($data['bank_account_id']);

    if ($bankAccount->user_id !== $userId) {
      throw new Exception('Invalid bank account');
    }

    return $this->repository->create([
      'user_id' => $userId,
      'bank_account_id' => $data['bank_account_id'],
      'amount' => $data['amount'],
      'status' => 'pending',
      'remarks' => $data['remarks'] ?? null,
    ]);
  }

  public function approvePayout($id, $remarks = null)
  {
    return DB::transaction(function () use ($id, $remarks) {
      $payout = $this->repository->getById($id);

      if ($payout->status !== 'pending') {
        throw new Exception('Payout already processed');
      }

      $payout->update([
        'status' => 'approved',
        'remarks' => $remarks,
        'processed_at' => now(),
      ]);

      return $payout;
    });
  }

  public function addBankAccount($userId, $data)
  {
    return $this->bankRepo->create(array_merge($data, ['user_id' => $userId]));
  }
}
