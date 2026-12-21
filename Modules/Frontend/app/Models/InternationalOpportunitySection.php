<?php

namespace Modules\Frontend\app\Models;

use Illuminate\Database\Eloquent\Model;

class InternationalOpportunitySection extends Model
{
    protected $fillable = ['content'];

    protected $casts = [
        'content' => 'array',
    ];

    public const DEFAULT_CONTENT = [
        'kicker' => 'International Career Opportunities',
        'title' => 'Build Your Healthcare Career Beyond Borders',
        'description' => 'Turn your caregiving skills into international career opportunities. Get professional training, career guidance, and preparation to explore healthcare employment opportunities abroad.',
        'primary_button_text' => 'Explore International Opportunities',
        'primary_button_url' => '#career-destinations',
        'secondary_button_text' => 'Get Career Guidance',
        'secondary_button_url' => '/contact',
        'hero_image' => null,
        'country_cards' => [
            [
                'flag' => '🇯🇵',
                'code' => 'JP',
                'name' => 'Japan',
                'courses_count' => 1,
                'course_name' => 'Kanto Caregiver Course',
                'salary' => 'JPY 1.8M-2.8M/yr',
                'local_income' => 'NPR 16-25 lakhs',
                'pathway' => 'SSW Visa pathway',
                'description' => 'SSW Visa pathway',
                'url' => '#',
            ],
            [
                'flag' => '🇮🇱',
                'code' => 'IL',
                'name' => 'Israel',
                'courses_count' => 1,
                'course_name' => 'G2G Caregiver Course',
                'salary' => 'USD 1,500-2,200/mo',
                'local_income' => 'NPR 2-3 lakhs/mo',
                'pathway' => 'Government G2G Program',
                'description' => 'Government G2G Program',
                'url' => '#',
            ],
            [
                'flag' => '🇦🇺',
                'code' => 'AU',
                'name' => 'Australia',
                'courses_count' => 2,
                'course_name' => 'Aged Care / Level IV',
                'salary' => 'AUD 45,000-65,000/yr',
                'local_income' => 'NPR 40-60 lakhs',
                'pathway' => 'High demand aged care',
                'description' => 'High demand aged care',
                'url' => '#',
            ],
            [
                'flag' => '🇨🇦',
                'code' => 'CA',
                'name' => 'Canada',
                'courses_count' => 3,
                'course_name' => 'PSW / CNA / Level IV',
                'salary' => 'CAD 35,000-55,000/yr',
                'local_income' => 'NPR 35-55 lakhs',
                'pathway' => 'PR immigration pathway',
                'description' => 'PR immigration pathway',
                'url' => '#',
            ],
            [
                'flag' => '🇺🇸',
                'code' => 'US',
                'name' => 'United States',
                'courses_count' => 2,
                'course_name' => 'CNA / Aged Care',
                'salary' => 'USD 28,000-48,000/yr',
                'local_income' => 'NPR 38-65 lakhs',
                'pathway' => 'H-2B & EB-3 Visa options',
                'description' => 'H-2B & EB-3 Visa options',
                'url' => '#',
            ],
            [
                'flag' => '🇬🇧',
                'code' => 'GB',
                'name' => 'United Kingdom',
                'courses_count' => 2,
                'course_name' => 'Aged Care / Level IV',
                'salary' => 'GBP 20,000-30,000/yr',
                'local_income' => 'NPR 38-52 lakhs',
                'pathway' => 'Health & Care Worker Visa',
                'description' => 'Health & Care Worker Visa',
                'url' => '#',
            ],
            [
                'flag' => '🇨🇾',
                'code' => 'CY',
                'name' => 'Cyprus',
                'courses_count' => 1,
                'course_name' => 'Cyprus Pathway',
                'salary' => 'EUR 700-1,200/mo',
                'local_income' => 'NPR 1.1-1.8 lakhs/mo',
                'pathway' => 'Category B Work Visa',
                'description' => 'Category B Work Visa',
                'url' => '#',
            ],
            [
                'flag' => '🇷🇴',
                'code' => 'RO',
                'name' => 'Romania',
                'courses_count' => 1,
                'course_name' => 'Romania Pathway',
                'salary' => 'EUR 500-900/mo',
                'local_income' => 'NPR 0.8-1.4 lakhs/mo',
                'pathway' => 'Gateway to Schengen EU Countries',
                'description' => 'Gateway to Schengen EU Countries',
                'url' => '#',
            ],
        ],
    ];
}
