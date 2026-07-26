<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NewsService;

class SyncNewsCommand extends Command
{
    protected $signature   = 'sync:news {--country : Also sync per-country articles}';
    protected $description = 'Synchronise news articles from GNews API';

    public function handle(NewsService $newsService): int
    {
        $this->info('Starting GNews supply-chain feed sync...');

        // Always sync the global topic feed
        $result = $newsService->syncNews();

        if ($result['success']) {
            $this->info($result['message']);
        } else {
            $this->warn($result['message']);
        }

        // Optionally also sync per-country
        if ($this->option('country')) {
            $this->info('Syncing per-country news...');
            $r2 = $newsService->syncNewsByCountry();
            $this->info($r2['message']);
        }

        return $result['success'] ? Command::SUCCESS : Command::FAILURE;
    }
}
