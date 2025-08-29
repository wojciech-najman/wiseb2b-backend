<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domains\Product\Services\CreateProductService;
use App\Domains\Product\Services\ProductFinalPriceService;
use App\Domains\Product\Services\GetProductService;
use App\Entity\Product;
use App\Support\Utils\MoneyFormatter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class ProductController extends AbstractController
{
    public function __construct(
        private readonly GetProductService $getProductService,
        private readonly ProductFinalPriceService $finalPriceService,
        private readonly CreateProductService $createProductService,
    )
    {}

    #[Route('/products', methods: ['GET'])]
    public function getProducts(
        #[MapQueryParameter]
        ?string $category = null,
        #[MapQueryParameter]
        ?string $priceGross = null,
    ): Response
    {
        return $this->json($this->getProductService->getProducts($category, $priceGross));
    }

    #[Route('/products', methods: ['POST'])]
    public function createProduct(
        #[MapRequestPayload]
        Product $product,
    ): Response
    {
        $this->createProductService->createProduct($product);

        return $this->json($product);
    }

    #[Route('/products/{id:product}/price', methods: ['GET'])]
    public function getDiscountedPrice(Product $product): Response
    {
        $discountedPrice = $this->finalPriceService->getPrice($product);

        return $this->json([
            'discountedPrice' => MoneyFormatter::format($discountedPrice),
        ]);
    }
}
