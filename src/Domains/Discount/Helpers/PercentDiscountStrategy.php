<?php

declare(strict_types=1);

namespace App\Domains\Discount\Helpers;

use App\Entity\Product;
use Money\Currency;
use Money\Money;

class PercentDiscountStrategy implements DiscountStrategy
{

    public function calculateDiscount(Product $product, float $discountValue): Money
    {
        return new Money($product->getPriceGross(), new Currency($product->getCurrency()))
            ->multiply((string)$discountValue)
            ->divide(100);
    }
}
