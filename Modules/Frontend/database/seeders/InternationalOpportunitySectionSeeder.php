<?php

namespace Modules\Frontend\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Frontend\app\Models\InternationalOpportunitySection;

class InternationalOpportunitySectionSeeder extends Seeder
{
    public function run(): void
    {
        InternationalOpportunitySection::updateOrCreate(
            ['id' => 1],
            ['content' => InternationalOpportunitySection::DEFAULT_CONTENT],
        );
    }
}
