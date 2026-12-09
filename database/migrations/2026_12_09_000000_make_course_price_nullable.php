<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->double('price')->nullable()->default(0)->change();
        });
    }

    public function down(): void
    {
        DB::table('courses')->whereNull('price')->update(['price' => 0]);

        Schema::table('courses', function (Blueprint $table) {
            $table->double('price')->default(0)->nullable(false)->change();
        });
    }
};
