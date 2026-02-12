<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Exception;

class RazorpayService
{
  protected $keyId;
  protected $keySecret;

  public function __construct()
  {
    $this->keyId = config('services.razorpay.key');
    $this->keySecret = config('services.razorpay.secret');
  }

  public function createOrder($amount, $receipt, $data = [])
  {
    // Mocking Razorpay Order Creation
    Log::info("Razorpay Order Created: Amount $amount, Receipt $receipt");

    return [
      'id' => 'order_' . uniqid(),
      'amount' => $amount * 100, // in paise
      'currency' => 'INR',
      'receipt' => $receipt,
      'status' => 'created',
    ];
  }

  public function verifySignature($attributes)
  {
    // Signature verification logic
    // In real app: check hash_hmac('sha256', $order_id . '|' . $payment_id, $this->keySecret)

    if (empty($attributes['razorpay_payment_id']) || empty($attributes['razorpay_signature'])) {
      return false;
    }

    return true; // Simplified for this implementation phase
  }
}
