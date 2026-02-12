<?php

namespace App\Http\Controllers\Api;

use App\Repositories\BankAccountRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class BankController extends BaseController
{
  protected $repository;

  public function __construct(BankAccountRepositoryInterface $repository)
  {
    $this->repository = $repository;
  }

  public function index(Request $request)
  {
    return $this->successResponse($this->repository->findByUserId($request->user()->id));
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'bank_name' => 'required|string',
      'account_number' => 'required|string',
      'ifsc_code' => 'required|string',
      'account_holder_name' => 'required|string',
    ]);

    if ($validator->fails()) {
      return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
    }

    $data = $request->all();
    $data['user_id'] = $request->user()->id;

    return $this->successResponse($this->repository->create($data), 'Bank account added', Response::HTTP_CREATED);
  }

  public function show($id)
  {
    $bank = $this->repository->findById($id);
    if (!$bank || $bank->user_id !== auth()->id()) {
      return $this->errorResponse('Not found', 404);
    }
    return $this->successResponse($bank);
  }

  public function update(Request $request, $id)
  {
    $bank = $this->repository->findById($id);
    if (!$bank || $bank->user_id !== auth()->id()) {
      return $this->errorResponse('Not found', 404);
    }

    return $this->successResponse($this->repository->update($id, $request->all()), 'Bank account updated');
  }

  public function destroy($id)
  {
    $bank = $this->repository->findById($id);
    if (!$bank || $bank->user_id !== auth()->id()) {
      return $this->errorResponse('Not found', 404);
    }

    $this->repository->delete($id);
    return $this->successResponse(null, 'Bank account deleted');
  }
}
