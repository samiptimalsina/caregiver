<?php

namespace Tests\Feature;

use App\Services\GoogleReviews\GoogleReviewSyncService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Modules\Testimonial\app\Helper\TestimonialHelper;
use Modules\Testimonial\app\Models\Testimonial;
use Tests\TestCase;

class GoogleReviewSyncTest extends TestCase
{
    use DatabaseTransactions;

    private const IMAGE_DIR = 'uploads/google-reviews-test/';

    // 1x1 PNG
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    /** Fake SerpApi review pages, newest first, keyed by next_page_token ('' = first page). */
    private array $pages;

    protected function setUp(): void
    {
        parent::setUp();

        // Isolate from real synced reviews; rolled back after each test.
        Testimonial::where('source', 'google')->delete();

        config([
            'google-reviews.driver' => 'serpapi',
            'google-reviews.place_id' => 'PLACE123',
            'google-reviews.serpapi.api_key' => 'test-key',
            'google-reviews.serpapi.max_pages' => 50,
            'google-reviews.min_rating_to_publish' => 1,
            'google-reviews.skip_without_text' => true,
            'google-reviews.image_path' => self::IMAGE_DIR,
        ]);

        $this->pages = [
            '' => ['next' => 'p2', 'reviews' => [
                $this->serpReview('r1', 'Ram Thapa', 5, 'Great caregiver training', '2026-12-01', reply: 'Thank you Ram!'),
                $this->serpReview('r2', 'Sita Rai', 4, '', '2026-11-28'), // rating only -> skipped
                $this->serpReview('r3', 'Hari KC', 5, 'Very helpful teachers', '2026-11-01', photo: null),
            ]],
            'p2' => ['next' => 'p3', 'reviews' => [
                $this->serpReview('r4', 'Gita Lama', 1, 'Not happy', '2026-10-10'),
                $this->serpReview('r5', 'Bina Shah', 5, 'Loved it', '2026-10-01'),
            ]],
            'p3' => ['next' => null, 'reviews' => [
                $this->serpReview('r6', 'Old Reviewer', 5, 'Good old days', '2026-09-01'),
            ]],
        ];

        $this->fakeHttp();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path(self::IMAGE_DIR));
        parent::tearDown();
    }

    public function test_first_sync_reads_every_page_and_saves_reviews(): void
    {
        $stats = $this->sync();

        $this->assertSame(['created' => 5, 'updated' => 0, 'skipped' => 1, 'total' => 6], $stats);
        $this->assertSame(3, $this->serpReviewRequests());

        $t = $this->testimonial('r1');
        $this->assertSame('5', (string) $t->rating);
        $this->assertSame(1, (int) $t->status);
        $this->assertSame('Thank you Ram!', $t->owner_reply);
        $this->assertSame('https://maps.google.com/user/r1', $t->author_url);
        $this->assertSame('2026-12-01', $t->reviewed_at->toDateString());
        $this->assertSame('2026-12-01', $t->created_at->toDateString(), 'created_at follows review date so sliders sort newest first');

        $tr = $t->translations()->first();
        $this->assertSame('Ram Thapa', $tr->name);
        $this->assertSame('Google Review', $tr->designation);
        $this->assertSame('Great caregiver training', $tr->comment);

        $this->assertStringStartsWith(self::IMAGE_DIR, $t->image);
        $this->assertFileExists(public_path($t->image));

        $this->assertNull(Testimonial::where('external_id', 'serp:r2')->first(), 'rating-only review is skipped');
    }

    public function test_reviewer_without_photo_gets_default_avatar(): void
    {
        $this->sync();

        $this->assertSame('uploads/website-images/default-avatar.png', $this->testimonial('r3')->image);
    }

    public function test_failed_photo_download_falls_back_to_default_avatar(): void
    {
        $this->fakeHttp(photoStatus: 404);
        $this->sync();

        $this->assertSame('uploads/website-images/default-avatar.png', $this->testimonial('r1')->image);
    }

    public function test_daily_sync_stops_after_first_page_once_reviews_exist(): void
    {
        $this->sync();
        $this->fakeHttp(); // reset recorded requests

        array_unshift($this->pages['']['reviews'], $this->serpReview('r0', 'New Student', 5, 'Just joined, amazing', '2026-12-07'));

        $stats = $this->sync();

        $this->assertSame(1, $this->serpReviewRequests(), 'only the first page is fetched');
        $this->assertSame(1, $stats['created']);
        $this->assertNotNull($this->testimonial('r0'));
        $this->assertSame(5 + 1, Testimonial::where('source', 'google')->count(), 'no duplicates');
    }

    public function test_full_sync_reads_every_page_even_when_reviews_exist(): void
    {
        $this->sync();
        $this->fakeHttp();

        $stats = $this->sync(full: true);

        $this->assertSame(3, $this->serpReviewRequests());
        $this->assertSame(['created' => 0, 'updated' => 5, 'skipped' => 1, 'total' => 6], $stats);
    }

    public function test_resync_updates_text_but_keeps_admin_hidden_status(): void
    {
        $this->sync();
        $this->testimonial('r1')->update(['status' => 0]);

        $this->pages['']['reviews'][0] = $this->serpReview('r1', 'Ram Thapa', 4, 'Edited: still great', '2026-12-01');
        $this->sync();

        $t = $this->testimonial('r1');
        $this->assertSame(0, (int) $t->status, 'admin hide is respected');
        $this->assertSame('4', (string) $t->rating);
        $this->assertSame('Edited: still great', $t->translations()->first()->comment);
    }

    public function test_low_ratings_are_imported_hidden_when_minimum_is_set(): void
    {
        config(['google-reviews.min_rating_to_publish' => 4]);
        $this->sync();

        $this->assertSame(0, (int) $this->testimonial('r4')->status);
        $this->assertSame(1, (int) $this->testimonial('r5')->status);
    }

    public function test_only_active_reviews_reach_the_frontend(): void
    {
        config(['google-reviews.min_rating_to_publish' => 4]);
        $this->sync();

        $names = getTestimonials(100)->map->name;
        $this->assertNotContains('Gita Lama', $names);
        $this->assertContains('Ram Thapa', $names);
    }

    public function test_review_summary_counts_only_active_google_reviews(): void
    {
        $this->sync();

        $summary = TestimonialHelper::getReviewSummary();

        $this->assertSame(5, $summary['count']);
        $this->assertSame(4.2, $summary['rating']);

        $this->testimonial('r1')->update(['status' => 0]);

        $summary = TestimonialHelper::getReviewSummary();

        $this->assertSame(4, $summary['count']);
        $this->assertSame(4.0, $summary['rating']);
    }

    public function test_place_id_is_looked_up_by_business_name_when_not_set(): void
    {
        config(['google-reviews.place_id' => null]);
        $this->sync();

        Http::assertSent(fn (Request $r) => ($r['engine'] ?? null) === 'google_maps'
            && $r['q'] === config('google-reviews.business_name'));
        Http::assertSent(fn (Request $r) => ($r['engine'] ?? null) === 'google_maps_reviews' && $r['place_id'] === 'LOOKED_UP_ID');
    }

    public function test_max_pages_caps_requests(): void
    {
        config(['google-reviews.serpapi.max_pages' => 2]);
        $this->sync();

        $this->assertSame(2, $this->serpReviewRequests());
    }

    public function test_command_reports_counts_and_supports_full_flag(): void
    {
        $this->artisan('google-reviews:sync')->expectsOutputToContain('serpapi')->assertSuccessful();
        $this->artisan('google-reviews:sync --full')->expectsOutputToContain('(full)')->assertSuccessful();
    }

    public function test_command_fails_cleanly_without_api_key(): void
    {
        config(['google-reviews.serpapi.api_key' => null]);

        $this->artisan('google-reviews:sync')->expectsOutputToContain('SERPAPI_KEY is not set')->assertFailed();
        $this->assertSame(0, Testimonial::where('source', 'google')->count());
    }

    public function test_serpapi_error_response_fails_without_saving(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['serpapi.com/*' => Http::response(['error' => 'Invalid API key.'])]);

        $this->artisan('google-reviews:sync')->expectsOutputToContain('Invalid API key')->assertFailed();
    }

    public function test_places_driver_maps_reviews_and_requests_larger_photo(): void
    {
        config(['google-reviews.places.api_key' => 'k']);
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake([
            'places.googleapis.com/*' => Http::response(['reviews' => [[
                'name' => 'places/P/reviews/1', 'rating' => 5,
                'text' => ['text' => 'translated'], 'originalText' => ['text' => 'original'],
                'authorAttribution' => ['displayName' => 'Asha', 'uri' => 'https://u', 'photoUri' => 'https://lh3.googleusercontent.com/a/x=s128-c0x00000000-cc-rp-mo'],
                'publishTime' => '2026-11-20T08:00:00Z',
            ]]]),
            'lh3.googleusercontent.com/*' => Http::response(base64_decode(self::PNG), 200, ['Content-Type' => 'image/png']),
        ]);

        $stats = $this->sync('places');

        $this->assertSame(1, $stats['created']);
        $this->assertSame('original', Testimonial::where('external_id', 'places:places/P/reviews/1')->first()->translations()->first()->comment);
        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '=s256-c'));
    }

    public function test_business_profile_driver_pages_and_maps_fields(): void
    {
        config(['google-reviews.business_profile' => [
            'client_id' => 'c', 'client_secret' => 's', 'refresh_token' => 'r', 'account_id' => 'A', 'location_id' => 'L',
        ]]);
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'tok']),
            'mybusiness.googleapis.com/*' => function (Request $r) {
                return str_contains($r->url(), 'pageToken=n2')
                    ? Http::response(['reviews' => [[
                        'reviewId' => 'b2', 'starRating' => 'FOUR', 'comment' => 'Nice',
                        'reviewer' => ['isAnonymous' => true, 'displayName' => 'Hidden'],
                        'createTime' => '2026-10-01T00:00:00Z', 'updateTime' => '2026-10-01T00:00:00Z',
                    ]]])
                    : Http::response(['nextPageToken' => 'n2', 'reviews' => [[
                        'reviewId' => 'b1', 'starRating' => 'FIVE',
                        'comment' => "Ramro chha\n\n(Translated by Google) It is good\n\n(Original)\nRamro chha",
                        'reviewer' => ['displayName' => 'Kiran'],
                        'reviewReply' => ['comment' => 'Dhanyabad'],
                        'createTime' => '2026-11-01T00:00:00Z', 'updateTime' => '2026-11-01T00:00:00Z',
                    ]]]);
            },
        ]);

        $stats = $this->sync('business_profile');

        $this->assertSame(2, $stats['created']);
        $b1 = Testimonial::where('external_id', 'gbp:b1')->first();
        $this->assertSame('5', (string) $b1->rating);
        $this->assertSame('Ramro chha', $b1->translations()->first()->comment);
        $this->assertSame('Dhanyabad', $b1->owner_reply);
        $this->assertSame('Google User', Testimonial::where('external_id', 'gbp:b2')->first()->translations()->first()->name);
        Http::assertSent(fn (Request $r) => $r->hasHeader('Authorization', 'Bearer tok'));
    }

    public function test_admin_sync_route_requires_login(): void
    {
        $this->post(route('admin.testimonial.sync-google'))->assertRedirect();
        $this->assertSame(0, Testimonial::where('source', 'google')->count());
    }

    private function sync(?string $driver = null, bool $full = false): array
    {
        return (new GoogleReviewSyncService())->sync($driver, $full);
    }

    private function testimonial(string $id): ?Testimonial
    {
        return Testimonial::where('external_id', 'serp:' . $id)->first();
    }

    private function serpReviewRequests(): int
    {
        return Http::recorded(fn (Request $r) => ($r['engine'] ?? null) === 'google_maps_reviews')->count();
    }

    private function fakeHttp(int $photoStatus = 200): void
    {
        // Re-create the factory so recorded requests start from zero.
        Http::swap(new \Illuminate\Http\Client\Factory());

        Http::fake([
            'serpapi.com/*' => function (Request $r) {
                if ($r['engine'] === 'google_maps') {
                    return Http::response(['place_results' => ['place_id' => 'LOOKED_UP_ID']]);
                }
                $page = $this->pages[$r['next_page_token'] ?? ''];

                return Http::response([
                    'reviews' => $page['reviews'],
                    'serpapi_pagination' => array_filter(['next_page_token' => $page['next']]),
                ]);
            },
            'photos.example.com/*' => $photoStatus === 200
                ? Http::response(base64_decode(self::PNG), 200, ['Content-Type' => 'image/png'])
                : Http::response('nope', $photoStatus, ['Content-Type' => 'text/html']),
        ]);
    }

    private function serpReview(string $id, string $name, int $rating, string $text, string $date, ?string $reply = null, ?string $photo = 'default'): array
    {
        return array_filter([
            'review_id' => $id,
            'user' => array_filter([
                'name' => $name,
                'link' => 'https://maps.google.com/user/' . $id,
                'thumbnail' => $photo === 'default' ? 'https://photos.example.com/' . $id . '.png' : $photo,
            ]),
            'rating' => $rating,
            'snippet' => $text,
            'extracted_snippet' => ['original' => $text],
            'iso_date' => $date . 'T10:00:00Z',
            'response' => $reply ? ['snippet' => $reply, 'extracted_snippet' => ['original' => $reply]] : null,
        ], fn ($v) => $v !== null);
    }
}
