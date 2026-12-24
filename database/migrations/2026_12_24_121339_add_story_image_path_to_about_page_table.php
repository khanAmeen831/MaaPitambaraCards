<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_page', function (Blueprint $table): void {
            $table->string('story_image_path')->nullable()->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('about_page', function (Blueprint $table): void {
            $table->dropColumn('story_image_path');
        });
    }
};
