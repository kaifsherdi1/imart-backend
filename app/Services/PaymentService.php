<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentService
{
  public function processPayment(array $data)
  {
    // Placeholder for real gateway logic
    $transactionId = 'TXN-' . strtoupper(Str::random(10));

    return Payment::create([
      'order_id' => $data['order_id'],
      'transaction_id' => $transactionId,
      'amount' => $data['amount'],
      'payment_method' => $data['method'] ?? 'manual',
      'status' => 'completed', // Simulate success
      'payment_details' => json_encode($data)
    ]);
  }
}
