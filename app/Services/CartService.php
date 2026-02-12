<?php

namespace App\Services;

use App\Repositories\CartRepositoryInterface;
use App\Models\CartItem;
use Illuminate\Support\Facades\Session;

class CartService extends BaseService
{
  public function __construct(CartRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function getCart($userId = null, $sessionId = null)
  {
    if ($userId) {
      $cart = $this->repository->findByUserId($userId);
    }
    else {
      $cart = $this->repository->findBySessionId($sessionId);
    }

    if (!$cart) {
      $cart = $this->repository->create([
        'user_id' => $userId,
        'session_id' => $sessionId,
        'status' => 'active'
      ]);
    }

    return $cart;
  }

  public function addItem($cartId, array $data)
  {
    $item = CartItem::where('cart_id', $cartId)
      ->where('product_id', $data['product_id'])
      ->where('product_variant_id', $data['product_variant_id'] ?? null)
      ->first();

    if ($item) {
      $item->increment('quantity', $data['quantity'] ?? 1);
    }
    else {
      $item = CartItem::create([
        'cart_id' => $cartId,
        'product_id' => $data['product_id'],
        'product_variant_id' => $data['product_variant_id'] ?? null,
        'quantity' => $data['quantity'] ?? 1,
        'price_at_time' => $data['price'] ?? null
      ]);
    }

    return $item;
  }

  public function updateItem($cartId, $itemId, $quantity)
  {
    $item = CartItem::where('cart_id', $cartId)->where('id', $itemId)->first();
    if ($item) {
      $item->update(['quantity' => $quantity]);
    }
    return $item;
  }

  public function removeItem($cartId, $itemId)
  {
    return CartItem::where('cart_id', $cartId)->where('id', $itemId)->delete();
  }

  public function clear($cartId)
  {
    return CartItem::where('cart_id', $cartId)->delete();
  }
}
