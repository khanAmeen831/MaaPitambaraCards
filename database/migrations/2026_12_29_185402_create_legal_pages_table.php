<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_pages', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->longText('terms_content');
            $table->longText('privacy_content');
        });

        DB::table('legal_pages')->insert([
            'id' => 1,
            'terms_content' => '',
            'privacy_content' => '',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_pages');
    }
};
