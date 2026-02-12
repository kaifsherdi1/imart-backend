<?php

namespace App\Http\Controllers\Api;

use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends BaseController
{
  protected $service;

  public function __construct(CartService $service)
  {
    $this->service = $service;
  }

  public function index(Request $request)
  {
    $userId = Auth::id();
    $sessionId = $request->header('X-Session-ID') ?? session()->getId();

    $cart = $this->service->getCart($userId, $sessionId);
    $cart->load('items.product', 'items.variant');

    return $this->successResponse($cart, 'Cart retrieved successfully');
  }

  public function store(Request $request)
  {
    $request->validate([
      'product_id' => 'required|exists:products,id',
      'product_variant_id' => 'nullable|exists:product_variants,id',
      'quantity' => 'integer|min:1'
    ]);

    $userId = Auth::id();
    $sessionId = $request->header('X-Session-ID') ?? session()->getId();

    $cart = $this->service->getCart($userId, $sessionId);
    $item = $this->service->addItem($cart->id, $request->all());

    return $this->successResponse($item, 'Item added to cart successfully');
  }

  public function update(Request $request, $itemId)
  {
    $request->validate([
      'quantity' => 'required|integer|min:1'
    ]);

    $userId = Auth::id();
    $sessionId = $request->header('X-Session-ID') ?? session()->getId();

    $cart = $this->service->getCart($userId, $sessionId);
    $item = $this->service->updateItem($cart->id, $itemId, $request->quantity);

    if (!$item) {
      return $this->errorResponse('Item not found in cart', 404);
    }

    return $this->successResponse($item, 'Cart updated successfully');
  }

  public function destroy(Request $request, $itemId)
  {
    $userId = Auth::id();
    $sessionId = $request->header('X-Session-ID') ?? session()->getId();

    $cart = $this->service->getCart($userId, $sessionId);
    $this->service->removeItem($cart->id, $itemId);

    return $this->successResponse(null, 'Item removed from cart');
  }

  public function clear(Request $request)
  {
    $userId = Auth::id();
    $sessionId = $request->header('X-Session-ID') ?? session()->getId();

    $cart = $this->service->getCart($userId, $sessionId);
    $this->service->clear($cart->id);

    return $this->successResponse(null, 'Cart cleared');
  }
}
