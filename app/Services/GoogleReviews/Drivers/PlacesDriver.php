<?php

namespace App\Services\GoogleReviews\Drivers;

use App\Services\GoogleReviews\GoogleReview;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Google Places API (New). Google only returns up to 5 reviews per place.
 * https://developers.google.com/maps/documentation/places/web-service/place-details
 */
class PlacesDriver implements ReviewDriver
{
    private const BASE = 'https://places.googleapis.com/v1/';

    public function __construct(private array $config) {}

    // Places returns a single page of at most 5 reviews, so $since is not needed.
    public function fetch(?CarbonInterface $since = null): iterable
    {
        $key = $this->config['places']['api_key'] ?? null;
        if (! $key) {
            throw new RuntimeException('GOOGLE_PLACES_API_KEY is not set.');
        }

        $placeId = $this->config['place_id'] ?: $this->findPlaceId($key);

        $response = Http::withHeaders([
            'X-Goog-Api-Key' => $key,
            'X-Goog-FieldMask' => 'id,displayName,rating,userRatingCount,reviews',
        ])->timeout(30)->get(self::BASE . 'places/' . $placeId, [
            'languageCode' => $this->config['places']['language'] ?? 'en',
        ])->throw()->json();

        foreach ($response['reviews'] ?? [] as $r) {
            yield new GoogleReview(
                externalId: 'places:' . ($r['name'] ?? md5(json_encode($r))),
                authorName: $r['authorAttribution']['displayName'] ?? 'Google User',
                rating: (int) ($r['rating'] ?? 0),
                text: $r['originalText']['text'] ?? $r['text']['text'] ?? '',
                photoUrl: $r['authorAttribution']['photoUri'] ?? null,
                authorUrl: $r['authorAttribution']['uri'] ?? null,
                reviewedAt: isset($r['publishTime']) ? Carbon::parse($r['publishTime']) : null,
            );
        }
    }

    private function findPlaceId(string $key): string
    {
        $name = $this->config['business_name'];

        return Cache::remember('google_reviews_place_id_' . md5($name), now()->addDays(30), function () use ($key, $name) {
            $places = Http::withHeaders([
                'X-Goog-Api-Key' => $key,
                'X-Goog-FieldMask' => 'places.id,places.displayName',
            ])->timeout(30)->post(self::BASE . 'places:searchText', [
                'textQuery' => $name,
            ])->throw()->json('places', []);

            if (empty($places[0]['id'])) {
                throw new RuntimeException("No Google place found for \"{$name}\". Set GOOGLE_REVIEWS_PLACE_ID.");
            }

            return $places[0]['id'];
        });
    }
}
