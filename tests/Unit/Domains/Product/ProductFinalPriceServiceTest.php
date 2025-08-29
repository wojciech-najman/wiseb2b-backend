<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domains\Product;

use App\Domains\Discount\Enums\DiscountTypes;
use App\Domains\Product\Services\ProductFinalPriceService;
use App\Entity\DiscountRule;
use App\Entity\Product;
use PHPUnit\Framework\TestCase;

class ProductFinalPriceServiceTest extends TestCase
{
    public function test_get_valid_percent_discounted_price(): void
    {
        $service = new ProductFinalPriceService();

        $discount = new DiscountRule();

        $discount->setType(DiscountTypes::PERCENT->value);
        $discount->setValue(10);

        $product = new Product();

        $product->setCurrency('PLN');
        $product->setPriceGross(1000);
        $product->setDiscount($discount);

        $price = $service->getPrice($product);

        $this->assertSame('900', $price->getAmount());
    }

    public function test_get_valid_price_with_no_discount(): void
    {
        $service = new ProductFinalPriceService();

        $product = new Product();

        $product->setCurrency('PLN');
        $product->setPriceGross(1000);

        $price = $service->getPrice($product);

        $this->assertSame('1000', $price->getAmount());
    }
}
