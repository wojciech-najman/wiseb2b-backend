<?php

declare(strict_types=1);

namespace App\Domains\Discount\Helpers;

use App\Entity\Product;
use Money\Money;

class DiscountCalculator
{
    private DiscountStrategy $discountStrategy;

    public function __construct(DiscountStrategy $discountStrategy)
    {
        $this->discountStrategy = $discountStrategy;
    }

    public function calculateDiscount(Product $product, float $discount): Money
    {
        return $this->discountStrategy->calculateDiscount($product, $discount);
    }
}
