<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findByCategoryAndPriceGross(?string $category, ?string $priceGross): array
    {
        $query = $this->createQueryBuilder('p');

        if ($category) {
            $query->andWhere('p.category = :category')
                ->setParameter('category', $category);
        }

        if ($priceGross) {
            $query->andWhere('p.priceGross = :priceGross')
                ->setParameter('priceGross', $priceGross * 100);
        }

        return $query->getQuery()->getResult();
    }

    public function findOneByExternalId(int $externalId): ?Product
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.externalId = :externalId')
            ->setParameter('externalId', $externalId)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
