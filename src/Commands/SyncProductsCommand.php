<?php

declare(strict_types=1);

namespace App\Commands;

use App\Domains\Product\Services\ProductSyncService;
use App\Support\Exceptions\DummyJsonException;
use App\Support\Http\DummyJsonHttp;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:sync-products')]
readonly class SyncProductsCommand
{
    public function __construct(
        private DummyJsonHttp $dummyJsonHttp,
        private ProductSyncService $productSyncService,
    ) {
    }

    public function __invoke(OutputInterface $output): int
    {
        $output->writeln('Starting retrieval products from DummyJSON');

        try {
            $products = $this->dummyJsonHttp->getProducts();
        } catch (DummyJsonException $e) {
            $output->writeln('Products retrieval error: ' . $e->getMessage());

            return Command::FAILURE;
        }

        $output->writeln('Products retrieved successfully. Starting sync with database');

        $this->productSyncService->sync($products);

        $output->writeln('Products synced successfully.');

        return Command::SUCCESS;
    }
}
