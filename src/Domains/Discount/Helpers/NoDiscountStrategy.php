<?php

declare(strict_types=1);

namespace App\Domains\Discount\Helpers;

use App\Entity\Product;
use Money\Currency;
use Money\Money;

class NoDiscountStrategy implements DiscountStrategy
{

    public function calculateDiscount(Product $product, float $discountValue): Money
    {
        return new Money(0, new Currency($product->getCurrency()));
    }
}
