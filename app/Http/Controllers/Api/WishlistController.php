<?php

namespace App\Http\Controllers\Api;

use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends BaseController
{
  protected $service;

  public function __construct(WishlistService $service)
  {
    $this->service = $service;
  }

  public function index()
  {
    $userId = Auth::id();
    $wishlist = $this->service->getWishlist($userId);
    $wishlist->load('product', 'variant');

    return $this->successResponse($wishlist, 'Wishlist retrieved successfully');
  }

  public function store(Request $request)
  {
    $request->validate([
      'product_id' => 'required|exists:products,id',
      'product_variant_id' => 'nullable|exists:product_variants,id'
    ]);

    $userId = Auth::id();
    $item = $this->service->toggleItem($userId, $request->all());

    $message = $item === true ? 'Item removed from wishlist' : 'Item added to wishlist';
    return $this->successResponse($item, $message);
  }

  public function destroy($id)
  {
    $this->service->delete($id);
    return $this->successResponse(null, 'Item removed from wishlist');
  }
}
