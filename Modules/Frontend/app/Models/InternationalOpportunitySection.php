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
                'flag' => '🇬🇧',
                'name' => 'United Kingdom',
                'description' => 'Caregiver & Healthcare Support',
                'url' => '#',
            ],
            [
                'flag' => '🇯🇵',
                'name' => 'Japan',
                'description' => 'Nursing Care & Elderly Support',
                'url' => '#',
            ],
            [
                'flag' => '🇩🇪',
                'name' => 'Germany',
                'description' => 'Healthcare & Elderly Care',
                'url' => '#',
            ],
            [
                'flag' => '🇦🇺',
                'name' => 'Australia',
                'description' => 'Aged Care Support',
                'url' => '#',
            ],
            [
                'flag' => '🇨🇦',
                'name' => 'Canada',
                'description' => 'Personal Support Worker',
                'url' => '#',
            ],
        ],
    ];
}
