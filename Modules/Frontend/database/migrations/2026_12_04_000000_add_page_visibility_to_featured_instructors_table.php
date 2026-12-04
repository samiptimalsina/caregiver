<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('featured_instructors', function (Blueprint $table) {
            $table->boolean('show_on_homepage')->default(true);
            $table->boolean('show_on_about_page')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('featured_instructors', function (Blueprint $table) {
            $table->dropColumn(['show_on_homepage', 'show_on_about_page']);
        });
    }
};
