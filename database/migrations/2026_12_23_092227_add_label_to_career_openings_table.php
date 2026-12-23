<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('career_openings', function (Blueprint $table): void {
            $table->string('label')->default('Example role');
        });
    }

    public function down(): void
    {
        Schema::table('career_openings', function (Blueprint $table): void {
            $table->dropColumn('label');
        });
    }
};
