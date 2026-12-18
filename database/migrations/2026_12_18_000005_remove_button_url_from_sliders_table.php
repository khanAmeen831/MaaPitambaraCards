<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('sliders', 'button_url')) {
            Schema::table('sliders', function (Blueprint $table): void {
                $table->dropColumn('button_url');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('sliders', 'button_url')) {
            Schema::table('sliders', function (Blueprint $table): void {
                $table->string('button_url', 2048)->nullable();
            });
        }
    }
};
