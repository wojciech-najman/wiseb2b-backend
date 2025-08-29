<?php

declare(strict_types=1);

namespace App\Domains\Product\Services;

use App\Domains\Discount\Enums\DiscountTypes;
use App\Entity\DiscountRule;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;

readonly class ProductSyncService
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function sync(array $products): void
    {
        foreach ($products as $product) {
            $this->syncProduct($product);
        }
    }

    private function syncProduct(array $data): void
    {
        $product = $this->entityManager->getRepository(Product::class)
            ->findOneByExternalId($data['id']);

        if (!$product) {
            $product = new Product();
        }

        $product->setExternalId($data['id']);
        $product->setName($data['title']);
        $product->setCategory($data['category']);
        $product->setPriceGross((int)($data['price'] * 100));
        $product->setCurrency('PLN');

        $this->entityManager->persist($product);

        $this->syncDiscountRule($product, $data);

        $this->entityManager->flush();
    }

    private function syncDiscountRule(Product $product, array $data): void
    {
        $discountRule = $this->entityManager->getRepository(DiscountRule::class)
            ->findOneByTypeAndValue(DiscountTypes::PERCENT->value, $data['discountPercentage']);

        if (!$discountRule) {
            $discountRule = new DiscountRule();
        }

        $discountRule->setType(DiscountTypes::PERCENT->value);
        $discountRule->setValue($data['discountPercentage']);

        $product->setDiscount($discountRule);

        $this->entityManager->persist($discountRule);
    }
}
