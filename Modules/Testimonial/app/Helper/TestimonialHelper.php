<?php

namespace Modules\Testimonial\app\Helper;

use Illuminate\Support\Facades\Cache;
use Modules\Testimonial\app\Models\Testimonial;

class TestimonialHelper {
    /**
     * Testimonials shown in the home / about page sliders. Kept small so the slider
     * doesn't render one pagination dot (and two images) for every imported Google review.
     */
    public const SLIDER_LIMIT = 10;

    public static function getAll($hours = 24, int $limit = self::SLIDER_LIMIT) {
        $lang = getSessionLanguage();
        $cacheKey = "testimonials_{$lang}";

        return Cache::remember($cacheKey, now()->addHours($hours), function () use ($lang, $limit) {
            return Testimonial::selectRaw("testimonials.image, testimonials.rating, t.name as translation_name, t.comment as translation_comment, t.designation as translation_designation")
                ->leftJoin('testimonial_translations as t', function ($q) use ($lang) {
                    $q->on('t.testimonial_id', '=', 'testimonials.id')
                        ->where('t.lang_code', $lang);
                })->where('status', 1)
                ->orderByDesc('testimonials.created_at')
                ->limit($limit)
                ->get();
        });
    }

    public static function getReviewSummary(): array {
        $summary = Testimonial::where('status', 1)
            ->where('source', 'google')
            ->selectRaw('COUNT(*) as count, COALESCE(AVG(rating), 0) as average_rating')
            ->first();

        return [
            'count' => (int) $summary->count,
            'rating' => (float) $summary->average_rating,
        ];
    }
}
