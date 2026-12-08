<?php

namespace App\Services\GoogleReviews\Drivers;

use App\Services\GoogleReviews\GoogleReview;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Google Business Profile API: every review of a location the account owns.
 * https://developers.google.com/my-business/reference/rest/v4/accounts.locations.reviews/list
 */
class BusinessProfileDriver implements ReviewDriver
{
    private const STARS = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];

    public function __construct(private array $config) {}

    public function fetch(?CarbonInterface $since = null): iterable
    {
        $c = $this->config['business_profile'];
        foreach (['client_id', 'client_secret', 'refresh_token', 'account_id', 'location_id'] as $k) {
            if (empty($c[$k])) {
                throw new RuntimeException('Google Business Profile setting missing: ' . $k);
            }
        }

        $token = $this->accessToken($c);
        $url = sprintf(
            'https://mybusiness.googleapis.com/v4/accounts/%s/locations/%s/reviews',
            $c['account_id'],
            $c['location_id']
        );

        $pageToken = null;
        do {
            $data = Http::withToken($token)->timeout(30)->get($url, array_filter([
                'pageSize' => 50,
                'orderBy' => 'updateTime desc',
                'pageToken' => $pageToken,
            ]))->throw()->json();

            $reachedOld = false;

            foreach ($data['reviews'] ?? [] as $r) {
                if ($since && isset($r['updateTime']) && Carbon::parse($r['updateTime'])->lt($since)) {
                    $reachedOld = true;
                }

                $anonymous = $r['reviewer']['isAnonymous'] ?? false;
                yield new GoogleReview(
                    externalId: 'gbp:' . $r['reviewId'],
                    authorName: $anonymous ? 'Google User' : ($r['reviewer']['displayName'] ?? 'Google User'),
                    rating: self::STARS[$r['starRating'] ?? ''] ?? 0,
                    text: $this->originalText($r['comment'] ?? ''),
                    photoUrl: $anonymous ? null : ($r['reviewer']['profilePhotoUrl'] ?? null),
                    reviewedAt: isset($r['createTime']) ? Carbon::parse($r['createTime']) : null,
                    ownerReply: $r['reviewReply']['comment'] ?? null,
                );
            }

            // Ordered by updateTime desc, so older pages hold nothing new.
            $pageToken = $reachedOld ? null : ($data['nextPageToken'] ?? null);
        } while ($pageToken);
    }

    private function accessToken(array $c): string
    {
        return Http::asForm()->timeout(30)->post('https://oauth2.googleapis.com/token', [
            'client_id' => $c['client_id'],
            'client_secret' => $c['client_secret'],
            'refresh_token' => $c['refresh_token'],
            'grant_type' => 'refresh_token',
        ])->throw()->json('access_token');
    }

    /**
     * Google appends "(Translated by Google) ... (Original) ..." to some comments; keep the original.
     */
    private function originalText(string $comment): string
    {
        if (str_contains($comment, '(Original)')) {
            return trim(substr($comment, strpos($comment, '(Original)') + strlen('(Original)')));
        }

        return trim($comment);
    }
}
