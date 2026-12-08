<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Driver
    |--------------------------------------------------------------------------
    | Where reviews are fetched from:
    |
    |  business_profile : Google Business Profile API (official, ALL reviews).
    |                     Needs the business owner's Google account (OAuth)
    |                     and approved API access.
    |  serpapi          : SerpApi "google_maps_reviews" (ALL reviews, paid,
    |                     no owner access needed).
    |  places           : Google Places API (New) (official, only the
    |                     5 "most relevant" reviews Google returns).
    */
    'driver' => env('GOOGLE_REVIEWS_DRIVER', 'serpapi'),

    // Business name as it appears on Google Maps (used to look up the place id).
    'business_name' => env('GOOGLE_REVIEWS_BUSINESS_NAME', 'Nirvan Caregiver and Vocational Training Center Pvt. Ltd.'),

    // Google Place ID. If empty, it is looked up from business_name (places / serpapi drivers).
    'place_id' => env('GOOGLE_REVIEWS_PLACE_ID'),

    // Text shown in the testimonial "designation" field.
    'designation' => env('GOOGLE_REVIEWS_DESIGNATION', 'Google Review'),

    // Reviews with a lower rating are imported but left inactive (hidden).
    'min_rating_to_publish' => (int) env('GOOGLE_REVIEWS_MIN_RATING', 1),

    // Skip reviews that are a star rating only, with no text.
    'skip_without_text' => (bool) env('GOOGLE_REVIEWS_SKIP_WITHOUT_TEXT', true),

    // Where reviewer profile pictures are stored (under public/).
    'image_path' => 'uploads/google-reviews/',

    // Daily run time of the scheduled sync (server timezone).
    'schedule_time' => env('GOOGLE_REVIEWS_SCHEDULE_TIME', '02:00'),

    'places' => [
        'api_key' => env('GOOGLE_PLACES_API_KEY'),
        'language' => env('GOOGLE_REVIEWS_LANGUAGE', 'en'),
    ],

    'business_profile' => [
        'client_id' => env('GOOGLE_BUSINESS_CLIENT_ID'),
        'client_secret' => env('GOOGLE_BUSINESS_CLIENT_SECRET'),
        'refresh_token' => env('GOOGLE_BUSINESS_REFRESH_TOKEN'),
        'account_id' => env('GOOGLE_BUSINESS_ACCOUNT_ID'),
        'location_id' => env('GOOGLE_BUSINESS_LOCATION_ID'),
    ],

    'serpapi' => [
        'api_key' => env('SERPAPI_KEY'),
        'language' => env('GOOGLE_REVIEWS_LANGUAGE', 'en'),
        // Safety cap on pages per run (each page ~10-20 reviews).
        'max_pages' => (int) env('SERPAPI_MAX_PAGES', 50),
    ],
];
