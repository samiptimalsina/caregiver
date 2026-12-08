<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('source', 30)->default('manual')->after('status')->index();
            $table->string('external_id')->nullable()->unique()->after('source');
            $table->string('author_url', 1000)->nullable()->after('external_id');
            $table->string('remote_image_url', 1000)->nullable()->after('author_url');
            $table->text('owner_reply')->nullable()->after('remote_image_url');
            $table->timestamp('reviewed_at')->nullable()->after('owner_reply');
            $table->timestamp('synced_at')->nullable()->after('reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropUnique(['external_id']);
            $table->dropIndex(['source']);
            $table->dropColumn(['source', 'external_id', 'author_url', 'remote_image_url', 'owner_reply', 'reviewed_at', 'synced_at']);
        });
    }
};
