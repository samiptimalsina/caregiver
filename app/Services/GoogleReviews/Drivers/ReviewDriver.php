<?php

namespace App\Services\GoogleReviews\Drivers;

use App\Services\GoogleReviews\GoogleReview;
use Carbon\CarbonInterface;

interface ReviewDriver
{
    /**
     * @param  CarbonInterface|null  $since  When given, drivers that page newest-first may stop
     *                                       once they reach reviews older than this.
     * @return iterable<GoogleReview>
     */
    public function fetch(?CarbonInterface $since = null): iterable;
}
