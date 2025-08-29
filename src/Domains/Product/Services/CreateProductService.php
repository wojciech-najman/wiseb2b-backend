<?php

declare(strict_types=1);

namespace App\Domains\Product\Services;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;

readonly class CreateProductService
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function createProduct(Product $product): void
    {
        $this->entityManager->persist($product);

        $this->entityManager->persist($product->getDiscount());

        $this->entityManager->flush();
    }
}
