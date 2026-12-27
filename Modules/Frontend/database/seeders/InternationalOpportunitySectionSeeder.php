<?php

namespace Modules\Frontend\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Frontend\app\Models\InternationalOpportunitySection;

class InternationalOpportunitySectionSeeder extends Seeder
{
    public function run(): void
    {
        $section = InternationalOpportunitySection::firstOrNew(['id' => 1]);
        $existingContent = is_array($section->content) ? $section->content : [];
        $content = array_replace(
            InternationalOpportunitySection::DEFAULT_CONTENT,
            $existingContent,
            ['country_cards' => InternationalOpportunitySection::DEFAULT_CONTENT['country_cards']],
        );

        $section->content = $content;
        $section->save();
    }
}
