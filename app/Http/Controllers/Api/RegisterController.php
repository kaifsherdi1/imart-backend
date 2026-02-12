<?php

namespace App\Http\Controllers\Api;

use App\Services\UserService;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class RegisterController extends BaseController
{
  protected $userService;
  protected $smsService;

  public function __construct(UserService $userService, SmsService $smsService)
  {
    $this->userService = $userService;
    $this->smsService = $smsService;
  }

  public function register(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users',
      'password' => 'required|string|min:8|confirmed',
      'role' => 'sometimes|string|exists:roles,name',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    $user = $this->userService->register($request->all());
    $token = $user->createToken('iMartToken')->plainTextToken;

    return $this->successResponse([
      'user' => $user,
      'token' => $token,
    ], 'User registered successfully', Response::HTTP_CREATED);
  }

  public function login(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'email' => 'required|string|email',
      'password' => 'required|string',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
      $user = Auth::user();
      $token = $user->createToken('iMartToken')->plainTextToken;

      return $this->successResponse([
        'user' => $user,
        'token' => $token,
      ], 'User logged in successfully');
    }

    return $this->errorResponse('Unauthorized', Response::HTTP_UNAUTHORIZED);
  }

  public function me(Request $request)
  {
    return $this->successResponse($request->user()->load('roles'));
  }

  public function logout(Request $request)
  {
    $request->user()->currentAccessToken()->delete();
    return $this->successResponse(null, 'Successfully logged out');
  }

  public function Distributor_register_ByAdmin(Request $request)
  {
    $data = $request->all();
    $data['role'] = 'Distributor';
    $user = $this->userService->register($data);
    return $this->successResponse($user, 'Distributor registered by Admin');
  }

  public function registerDistributor(Request $request)
  {
    $data = $request->all();
    $data['role'] = 'Distributor';
    $user = $this->userService->register($data);
    return $this->successResponse($user, 'Distributor registered');
  }

  public function registerWthReferral(Request $request)
  {
    $user = $this->userService->register($request->all());
    return $this->successResponse($user, 'User registered with referral');
  }

  public function registerVendor(Request $request)
  {
    $data = $request->all();
    $data['role'] = 'Vendor';
    $user = $this->userService->register($data);
    return $this->successResponse($user, 'Vendor registered');
  }

  public function CreateUserByAdmin(Request $request)
  {
    $user = $this->userService->register($request->all());
    return $this->successResponse($user, 'User created by Admin');
  }


  public function sendOtp(Request $request)
  {
    $result = $this->smsService->sendOtp($request->phone);
    return $this->successResponse($result);
  }

  public function verifyOtp(Request $request)
  {
    $verified = $this->smsService->verifyOtp($request->phone, $request->otp);

    if (!$verified) {
      return $this->errorResponse('Invalid or expired OTP', Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    return $this->successResponse(null, 'OTP verified successfully');
  }
}
