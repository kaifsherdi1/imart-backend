<?php

namespace App\Services;

use App\Repositories\CouponRepositoryInterface;
use App\Models\Coupon;
use Carbon\Carbon;

class CouponService extends BaseService
{
  public function __construct(CouponRepositoryInterface $repository)
  {
    parent::__construct($repository);
  }

  public function validateCoupon(string $code, float $orderAmount, int $userId)
  {
    $coupon = $this->repository->findByCode($code);

    if (!$coupon) {
      return ['valid' => false, 'message' => 'Invalid coupon code'];
    }

    if ($coupon->expiry_date && Carbon::parse($coupon->expiry_date)->isPast()) {
      return ['valid' => false, 'message' => 'Coupon has expired'];
    }

    if ($coupon->min_spend && $orderAmount < $coupon->min_spend) {
      return ['valid' => false, 'message' => 'Minimum spend of ' . $coupon->min_spend . ' required'];
    }

    if ($coupon->usage_limit && $coupon->usage_count >= $coupon->usage_limit) {
      return ['valid' => false, 'message' => 'Coupon usage limit reached'];
    }

    // Add more logic here (e.g., user-specific limits)

    return ['valid' => true, 'coupon' => $coupon];
  }

  public function calculateDiscount(Coupon $coupon, float $subtotal)
  {
    if ($coupon->type === 'percentage') {
      $discount = ($subtotal * $coupon->value) / 100;
    }
    else {
      $discount = $coupon->value;
    }

    return min($discount, $subtotal); // Ensure discount doesn't exceed subtotal
  }
}
