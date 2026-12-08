<?php

namespace App\Services\GoogleReviews;

use App\Services\GoogleReviews\Drivers\BusinessProfileDriver;
use App\Services\GoogleReviews\Drivers\PlacesDriver;
use App\Services\GoogleReviews\Drivers\ReviewDriver;
use App\Services\GoogleReviews\Drivers\SerpApiDriver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Modules\Testimonial\app\Models\Testimonial;
use Modules\Testimonial\app\Models\TestimonialTranslation;
use Modules\Testimonial\app\Service\TestimonialCacheClear;
use Throwable;

class GoogleReviewSyncService
{
    public const SOURCE = 'google';

    private const DEFAULT_AVATAR = 'uploads/website-images/default-avatar.png';

    private array $config;

    public function __construct(?array $config = null)
    {
        $this->config = $config ?? config('google-reviews');
    }

    public function driver(?string $name = null): ReviewDriver
    {
        return match ($name ?? $this->config['driver']) {
            'places' => new PlacesDriver($this->config),
            'business_profile' => new BusinessProfileDriver($this->config),
            'serpapi' => new SerpApiDriver($this->config),
            default => throw new InvalidArgumentException('Unknown Google reviews driver: ' . ($name ?? $this->config['driver'])),
        };
    }

    /**
     * Days before the newest synced review to keep reading, so reviews posted around the
     * same time, or edited recently, are still picked up.
     */
    private const OVERLAP_DAYS = 7;

    /**
     * @param  bool  $full  Re-read every review instead of stopping at already-synced ones.
     * @return array{created:int, updated:int, skipped:int, total:int}
     */
    public function sync(?string $driver = null, bool $full = false): array
    {
        $since = $full ? null : $this->incrementalSince();
        $stats = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'total' => 0];
        $languages = allLanguages()->pluck('code')->filter()->values();
        if ($languages->isEmpty()) {
            $languages = collect([config('app.locale', 'en')]);
        }

        // Avoid clearing the testimonial cache on every single save.
        Testimonial::withoutEvents(function () use ($driver, $since, $languages, &$stats) {
            foreach ($this->driver($driver)->fetch($since) as $review) {
                $stats['total']++;

                if ($review->rating < 1 || ($this->config['skip_without_text'] && trim($review->text) === '')) {
                    $stats['skipped']++;
                    continue;
                }

                try {
                    $created = $this->upsert($review, $languages->all());
                    $stats[$created ? 'created' : 'updated']++;
                } catch (Throwable $e) {
                    $stats['skipped']++;
                    Log::warning('Google review sync failed for ' . $review->externalId . ': ' . $e->getMessage());
                }
            }
        });

        TestimonialCacheClear::clear();

        return $stats;
    }

    /**
     * Null (read everything) until at least one Google review has been synced.
     */
    private function incrementalSince(): ?\Carbon\CarbonInterface
    {
        $latest = Testimonial::where('source', self::SOURCE)->max('reviewed_at');

        return $latest ? \Illuminate\Support\Carbon::parse($latest)->subDays(self::OVERLAP_DAYS) : null;
    }

    /**
     * Returns true when a new testimonial was created.
     */
    private function upsert(GoogleReview $review, array $languages): bool
    {
        return DB::transaction(function () use ($review, $languages) {
            $testimonial = Testimonial::where('external_id', $review->externalId)->first();
            $isNew = ! $testimonial;

            if ($isNew) {
                $testimonial = new Testimonial();
                $testimonial->source = self::SOURCE;
                $testimonial->external_id = $review->externalId;
                // New reviews are published unless below the minimum rating.
                // Existing ones keep whatever status the admin set.
                $testimonial->status = $review->rating >= $this->config['min_rating_to_publish'] ? 1 : 0;
                $testimonial->created_at = $review->reviewedAt ?? now();
            }

            $testimonial->rating = $review->rating;
            $testimonial->author_url = $review->authorUrl;
            $testimonial->owner_reply = $review->ownerReply;
            $testimonial->reviewed_at = $review->reviewedAt;
            $testimonial->synced_at = now();

            $this->syncImage($testimonial, $review->photoUrl);
            $testimonial->save();

            foreach ($languages as $code) {
                TestimonialTranslation::updateOrCreate(
                    ['testimonial_id' => $testimonial->id, 'lang_code' => $code],
                    [
                        'name' => mb_substr($review->authorName, 0, 255),
                        'designation' => $this->config['designation'],
                        'comment' => $review->text,
                    ]
                );
            }

            return $isNew;
        });
    }

    /**
     * Download the reviewer's profile picture locally (Google photo URLs can expire).
     */
    private function syncImage(Testimonial $testimonial, ?string $url): void
    {
        $hasLocalFile = $testimonial->image && $testimonial->image !== self::DEFAULT_AVATAR
            && File::exists(public_path($testimonial->image));

        if (! $url) {
            if (! $hasLocalFile) {
                $testimonial->image = self::DEFAULT_AVATAR;
            }
            return;
        }

        if ($hasLocalFile && $testimonial->remote_image_url === $url) {
            return;
        }

        try {
            $response = Http::timeout(20)->get($this->largerGooglePhoto($url));
            $type = $response->header('Content-Type');

            if (! $response->successful() || ! str_starts_with((string) $type, 'image/')) {
                throw new \RuntimeException('HTTP ' . $response->status() . ' ' . $type);
            }

            $ext = match (true) {
                str_contains($type, 'png') => 'png',
                str_contains($type, 'webp') => 'webp',
                str_contains($type, 'gif') => 'gif',
                default => 'jpg',
            };

            $dir = trim($this->config['image_path'], '/') . '/';
            File::ensureDirectoryExists(public_path($dir));
            $path = $dir . 'review-' . substr(sha1($testimonial->external_id), 0, 16) . '.' . $ext;

            File::put(public_path($path), $response->body());

            if ($hasLocalFile && $testimonial->image !== $path && str_starts_with($testimonial->image, $dir)) {
                File::delete(public_path($testimonial->image));
            }

            $testimonial->image = $path;
            $testimonial->remote_image_url = $url;
        } catch (Throwable $e) {
            Log::info('Google review photo download failed: ' . $e->getMessage());
            if (! $hasLocalFile) {
                $testimonial->image = self::DEFAULT_AVATAR;
            }
        }
    }

    /**
     * googleusercontent photos carry a size suffix like "=s128-c0x00000000-cc-rp-mo"; ask for 256px.
     */
    private function largerGooglePhoto(string $url): string
    {
        if (! str_contains($url, 'googleusercontent.com')) {
            return $url;
        }

        return preg_replace('/=s\d+(-[^\/?]*)?$/', '=s256-c', $url) ?: $url;
    }
}
