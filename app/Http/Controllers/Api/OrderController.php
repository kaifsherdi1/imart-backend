<?php

namespace App\Http\Controllers\Api;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use OpenApi\Attributes as OA;

class OrderController extends BaseController
{
    protected $orderService;
    protected $invoiceService;

    public function __construct(OrderService $orderService, \App\Services\InvoiceService $invoiceService)
    {
        $this->orderService = $orderService;
        $this->invoiceService = $invoiceService;
    }

    /**
     * @OA\Get(
     *     path="/api/v1/orders",
     *     operationId="getOrders",
     *     tags={"Orders"},
     *     summary="Get authenticated user orders",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function index(Request $request)
    {
        return $this->successResponse($request->user()->orders()->latest()->get());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/orders",
     *     operationId="storeOrder",
     *     tags={"Orders"},
     *     summary="Place a new order",
     *     security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"subtotal", "grand_total"},
     *             @OA\Property(property="subtotal", type="number"),
     *             @OA\Property(property="grand_total", type="number"),
     *             @OA\Property(property="payment_method", type="string", example="cod")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Order placed successfully")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = $request->user()->id;
        $order = $this->orderService->placeOrder($data);
        return $this->successResponse($order, 'Order placed successfully', Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/orders/{id}",
     *     operationId="getOrder",
     *     tags={"Orders"},
     *     summary="Get specific order details",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=404, description="Order not found")
     * )
     */
    public function show($id)
    {
        $order = $this->orderService->getById($id);
        if (!$order) {
            return $this->errorResponse('Order not found', Response::HTTP_NOT_FOUND);
        }
        return $this->successResponse($order->load(['items.product', 'user', 'address']));
    }

    /**
     * @OA\Put(
     *     path="/api/v1/orders/{id}/status",
     *     operationId="updateOrderStatus",
     *     tags={"Orders"},
     *     summary="Update order status",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"status"},
     *             @OA\Property(property="status", type="string", example="processing")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Order status updated")
     * )
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Error', Response::HTTP_UNPROCESSABLE_ENTITY, $validator->errors());
        }

        $updated = $this->orderService->update($id, ['status' => $request->status]);
        if (!$updated) {
            return $this->errorResponse('Order not found or update failed', Response::HTTP_NOT_FOUND);
        }

        return $this->successResponse($this->orderService->getById($id), 'Order status updated successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/v1/orders/{id}/invoice",
     *     operationId="downloadInvoice",
     *     tags={"Orders"},
     *     summary="Download order invoice as PDF",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="PDF file stream")
     * )
     */
    public function downloadInvoice($id)
    {
        $order = $this->orderService->getById($id);
        if (!$order) {
            return $this->errorResponse('Order not found', Response::HTTP_NOT_FOUND);
        }

        // Check authorization: User can only download their own invoice (unless admin)
        $user = request()->user();
        if ($user->id !== $order->user_id && !$user->hasAnyRole(['admin', 'accountant', 'product_manager'])) { // simplified check
            return $this->errorResponse('Unauthorized', Response::HTTP_FORBIDDEN);
        }

        $pdf = $this->invoiceService->generateInvoice($order);
        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}
