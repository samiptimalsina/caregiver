<?php

namespace App\Services\GoogleReviews;

use Carbon\CarbonInterface;

/**
 * A review normalized from any driver.
 */
class GoogleReview
{
    public function __construct(
        public readonly string $externalId,
        public readonly string $authorName,
        public readonly int $rating,
        public readonly string $text,
        public readonly ?string $photoUrl = null,
        public readonly ?string $authorUrl = null,
        public readonly ?CarbonInterface $reviewedAt = null,
        public readonly ?string $ownerReply = null,
    ) {}
}
