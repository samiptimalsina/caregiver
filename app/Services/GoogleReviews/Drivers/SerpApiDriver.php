<?php

namespace App\Services\GoogleReviews\Drivers;

use App\Services\GoogleReviews\GoogleReview;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * SerpApi Google Maps Reviews: all public reviews, newest first.
 * https://serpapi.com/google-maps-reviews-api
 */
class SerpApiDriver implements ReviewDriver
{
    private const URL = 'https://serpapi.com/search.json';

    public function __construct(private array $config) {}

    public function fetch(?CarbonInterface $since = null): iterable
    {
        $key = $this->config['serpapi']['api_key'] ?? null;
        if (! $key) {
            throw new RuntimeException('SERPAPI_KEY is not set.');
        }

        $placeId = $this->config['place_id'] ?: $this->findPlaceId($key);
        $maxPages = max(1, $this->config['serpapi']['max_pages'] ?? 50);
        $next = null;

        for ($page = 0; $page < $maxPages; $page++) {
            $data = Http::timeout(60)->get(self::URL, array_filter([
                'engine' => 'google_maps_reviews',
                'place_id' => $placeId,
                'sort_by' => 'newestFirst',
                'hl' => $this->config['serpapi']['language'] ?? 'en',
                'next_page_token' => $next,
                'api_key' => $key,
            ]))->throw()->json();

            if (! empty($data['error'])) {
                throw new RuntimeException('SerpApi: ' . $data['error']);
            }

            $reachedOld = false;

            foreach ($data['reviews'] ?? [] as $r) {
                $reviewedAt = isset($r['iso_date']) ? Carbon::parse($r['iso_date']) : null;
                if ($since && $reviewedAt && $reviewedAt->lt($since)) {
                    $reachedOld = true;
                }

                yield new GoogleReview(
                    externalId: 'serp:' . ($r['review_id'] ?? md5(($r['user']['name'] ?? '') . ($r['iso_date'] ?? ''))),
                    authorName: $r['user']['name'] ?? 'Google User',
                    rating: (int) round($r['rating'] ?? 0),
                    text: $r['extracted_snippet']['original'] ?? $r['snippet'] ?? '',
                    photoUrl: $r['user']['thumbnail'] ?? null,
                    authorUrl: $r['user']['link'] ?? null,
                    reviewedAt: $reviewedAt,
                    ownerReply: $r['response']['extracted_snippet']['original'] ?? $r['response']['snippet'] ?? null,
                );
            }

            // Reviews are newest first: once a page reaches already-synced dates, later pages hold nothing new.
            $next = $data['serpapi_pagination']['next_page_token'] ?? null;
            if (! $next || $reachedOld) {
                break;
            }
        }
    }

    private function findPlaceId(string $key): string
    {
        $name = $this->config['business_name'];

        return Cache::remember('google_reviews_serp_place_id_' . md5($name), now()->addDays(30), function () use ($key, $name) {
            $data = Http::timeout(60)->get(self::URL, [
                'engine' => 'google_maps',
                'type' => 'search',
                'q' => $name,
                'api_key' => $key,
            ])->throw()->json();

            $id = $data['place_results']['place_id'] ?? $data['local_results'][0]['place_id'] ?? null;
            if (! $id) {
                throw new RuntimeException("No Google place found for \"{$name}\". Set GOOGLE_REVIEWS_PLACE_ID.");
            }

            return $id;
        });
    }
}
