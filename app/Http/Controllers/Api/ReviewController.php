<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class ReviewController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v1/products/{productId}/reviews",
     *     operationId="getProductReviews",
     *     tags={"Reviews"},
     *     summary="Get reviews for a product",
     *     @OA\Parameter(name="productId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function index($productId)
    {
        $product = Product::findOrFail($productId);
        return $this->successResponse($product->reviews()->where('status', 'approved')->latest()->get());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/reviews",
     *     operationId="storeReview",
     *     tags={"Reviews"},
     *     summary="Submit a new review",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"product_id", "rating"},
     *             @OA\Property(property="product_id", type="integer"),
     *             @OA\Property(property="rating", type="integer", minimum=1, maximum=5),
     *             @OA\Property(property="comment", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Review submitted successfully")
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
        }

        $review = $request->user()->reviews()->create($request->all());
        return $this->successResponse($review, 'Review submitted successfully', Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/reviews/{id}",
     *     operationId="getReview",
     *     tags={"Reviews"},
     *     summary="Get specific review details",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function show($id)
    {
        $review = Review::findOrFail($id);
        return $this->successResponse($review);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/reviews/{id}",
     *     operationId="updateReview",
     *     tags={"Reviews"},
     *     summary="Update a review",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent()),
     *     @OA\Response(response=200, description="Review updated successfully")
     * )
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
        }

        $review->update($request->all());
        return $this->successResponse($review, 'Review updated successfully');
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/reviews/{id}",
     *     operationId="deleteReview",
     *     tags={"Reviews"},
     *     summary="Delete a review",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Review deleted successfully")
     * )
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return $this->successResponse(null, 'Review deleted successfully');
    }

    /**
     * @OA\Post(
     *     path="/api/v1/reviews/{id}/approve",
     *     operationId="approveReview",
     *     tags={"Reviews"},
     *     summary="Approve a review (Admin)",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Review approved successfully")
     * )
     */
    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['status' => 'approved']);
        return $this->successResponse(null, 'Review approved successfully');
    }
}
