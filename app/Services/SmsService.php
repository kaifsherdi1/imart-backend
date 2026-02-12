<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

class SmsService
{
  protected $apiKey;
  protected $senderId;

  public function __construct()
  {
    $this->apiKey = config('services.sms.key');
    $this->senderId = config('services.sms.sender');
  }

  public function sendOtp($phone)
  {
    $otp = rand(100000, 999999);
    $expiresAt = now()->addMinutes(10);

    // Store OTP in cache for verification
    Cache::put("otp_$phone", $otp, $expiresAt);

    Log::info("SMS OTP Sent to $phone: $otp. Expires at $expiresAt");

    // Mocking External Gateway call
    // Http::get("https://api.sms-gateway.com/send", [...]);

    return [
      'status' => 'success',
      'message' => 'OTP sent successfully',
      'expires_in' => 600 // seconds
    ];
  }

  public function verifyOtp($phone, $otp)
  {
    $cachedOtp = Cache::get("otp_$phone");

    if (!$cachedOtp || (int)$cachedOtp !== (int)$otp) {
      return false;
    }

    Cache::forget("otp_$phone");
    return true;
  }
}
