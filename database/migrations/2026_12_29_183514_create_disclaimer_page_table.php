<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disclaimer_page', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->longText('content');
        });

        DB::table('disclaimer_page')->insert(['id' => 1, 'content' => '']);
    }

    public function down(): void
    {
        Schema::dropIfExists('disclaimer_page');
    }
};
