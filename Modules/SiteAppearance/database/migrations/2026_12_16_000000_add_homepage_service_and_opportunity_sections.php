<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_settings', function (Blueprint $table) {
            $table->boolean('services_section')->default(1);
            $table->boolean('international_opportunities_section')->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('section_settings', function (Blueprint $table) {
            $table->dropColumn(['services_section', 'international_opportunities_section']);
        });
    }
};
