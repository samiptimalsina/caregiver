<?php

namespace App\Console\Commands;

use App\Services\GoogleReviews\GoogleReviewSyncService;
use Illuminate\Console\Command;
use Throwable;

class SyncGoogleReviews extends Command
{
    protected $signature = 'google-reviews:sync {--driver= : places, business_profile or serpapi (defaults to GOOGLE_REVIEWS_DRIVER)}
        {--full : Re-read every review instead of stopping at already-synced ones}';

    protected $description = 'Fetch Google reviews for the business and save new or changed ones as testimonials';

    public function handle(GoogleReviewSyncService $service): int
    {
        $driver = $this->option('driver') ?: config('google-reviews.driver');
        $full = (bool) $this->option('full');
        $this->info("Syncing Google reviews using [{$driver}] driver" . ($full ? ' (full)' : '') . '...');

        try {
            $stats = $service->sync($driver, $full);
        } catch (Throwable $e) {
            report($e);
            $this->error('Google review sync failed: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->table(['Fetched', 'Created', 'Updated', 'Skipped'], [[
            $stats['total'], $stats['created'], $stats['updated'], $stats['skipped'],
        ]]);

        return self::SUCCESS;
    }
}
