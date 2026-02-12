<?php

namespace App\Http\Controllers\Api;

use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ResetPasswordSmsController extends BaseController
{
  protected $service;

  public function __construct(SmsService $service)
  {
    $this->service = $service;
  }

  public function sendOtp(Request $request)
  {
    $request->validate(['phone' => 'required|string']);
    $result = $this->service->sendOtp($request->phone);
    return $this->successResponse($result, 'Password reset OTP sent');
  }

  public function verifyOtp(Request $request)
  {
    $request->validate([
      'phone' => 'required|string',
      'otp' => 'required|string',
    ]);

    $verified = $this->service->verifyOtp($request->phone, $request->otp);

    if (!$verified) {
      return $this->errorResponse('Invalid or expired OTP', Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    return $this->successResponse(null, 'OTP verified. You can now reset your password.');
  }
}
