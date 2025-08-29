<?php

declare(strict_types=1);

namespace App\Domains\Product\Services;

use App\Domains\Discount\Enums\DiscountTypes;
use App\Domains\Discount\Helpers\DiscountCalculator;
use App\Domains\Discount\Helpers\NoDiscountStrategy;
use App\Domains\Discount\Helpers\PercentDiscountStrategy;
use App\Entity\Product;
use Money\Currency;
use Money\Money;

readonly class ProductFinalPriceService
{
    public function getPrice(Product $product): Money
    {
        $priceCalculator = match ($product->getDiscount()?->getType()) {
            DiscountTypes::PERCENT->value => new DiscountCalculator(new PercentDiscountStrategy()),
            default => new DiscountCalculator(new NoDiscountStrategy()),
        };

        $discount = $priceCalculator->calculateDiscount($product, $product->getDiscount()?->getValue() ?? 0.00);

        $basePrice = new Money($product->getPriceGross(), new Currency($product->getCurrency()));

        return $basePrice->subtract($discount);
    }
}
