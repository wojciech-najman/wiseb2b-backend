<?php

declare(strict_types=1);

namespace App\Domains\Product\Services;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;

readonly class GetProductService
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function getProducts(?string $category, ?string $priceGross): array
    {
        return $this->entityManager->getRepository(Product::class)
            ->findByCategoryAndPriceGross($category, $priceGross);
    }
}
