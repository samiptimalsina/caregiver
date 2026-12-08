<?php

namespace App\Services\GoogleReviews\Drivers;

use App\Services\GoogleReviews\GoogleReview;

interface ReviewDriver
{
    /**
     * @return iterable<GoogleReview>
     */
    public function fetch(): iterable;
}
