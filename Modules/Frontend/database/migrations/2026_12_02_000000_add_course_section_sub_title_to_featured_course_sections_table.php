<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('featured_course_sections', function (Blueprint $table) {
            $table->string('course_section_sub_title')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('featured_course_sections', function (Blueprint $table) {
            $table->dropColumn('course_section_sub_title');
        });
    }
};
