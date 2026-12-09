<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('lang_code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['service_id', 'lang_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_translations');
    }
};
