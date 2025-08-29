<?php

declare(strict_types=1);

namespace App\Domains\Discount\Helpers;

use App\Entity\Product;
use Money\Money;

interface DiscountStrategy
{
    public function calculateDiscount(Product $product, float $discountValue): Money;
}
