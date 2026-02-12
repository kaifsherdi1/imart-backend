<?php

namespace App\Http\Controllers\Api;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class AddressController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v1/addresses",
     *     operationId="getAddresses",
     *     tags={"Billing"},
     *     summary="Get authenticated user addresses",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function index(Request $request)
    {
        return $this->successResponse($request->user()->addresses);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/addresses",
     *     operationId="storeAddress",
     *     tags={"Billing"},
     *     summary="Add a new address",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"type", "first_name", "last_name", "phone", "address_line_1", "city", "state", "zip_code", "country"},
     *             @OA\Property(property="type", type="string", example="shipping"),
     *             @OA\Property(property="first_name", type="string"),
     *             @OA\Property(property="last_name", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *             @OA\Property(property="address_line_1", type="string"),
     *             @OA\Property(property="city", type="string"),
     *             @OA\Property(property="state", type="string"),
     *             @OA\Property(property="zip_code", type="string"),
     *             @OA\Property(property="country", type="string"),
     *             @OA\Property(property="is_default", type="boolean")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Address added successfully")
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:billing,shipping',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line_1' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip_code' => 'required|string',
            'country' => 'required|string',
            'is_default' => 'boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
        }

        $address = $request->user()->addresses()->create($request->all());

        if ($request->is_default) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        return $this->successResponse($address, 'Address added successfully', Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/addresses/{id}",
     *     operationId="getAddress",
     *     tags={"Billing"},
     *     summary="Get specific address details",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=404, description="Address not found")
     * )
     */
    public function show($id, Request $request)
    {
        $address = $request->user()->addresses()->where('id', $id)->first();
        if (!$address) {
            return $this->errorResponse('Address not found', 404);
        }
        return $this->successResponse($address);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/addresses/{id}",
     *     operationId="updateAddress",
     *     tags={"Billing"},
     *     summary="Update an address",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response=200, description="Address updated successfully"),
     *     @OA\Response(response=404, description="Address not found")
     * )
     */
    public function update(Request $request, $id)
    {
        $address = $request->user()->addresses()->where('id', $id)->first();
        if (!$address) {
            return $this->errorResponse('Address not found', 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|required|in:billing,shipping',
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'is_default' => 'boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
        }

        $address->update($request->all());

        if ($request->is_default) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        return $this->successResponse($address, 'Address updated successfully');
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/addresses/{id}",
     *     operationId="deleteAddress",
     *     tags={"Billing"},
     *     summary="Delete an address",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Address deleted successfully")
     * )
     */
    public function destroy($id, Request $request)
    {
        $address = $request->user()->addresses()->where('id', $id)->first();
        if (!$address) {
            return $this->errorResponse('Address not found', 404);
        }

        $address->delete();
        return $this->successResponse(null, 'Address deleted successfully');
    }
}
