<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['deleted_at', 'parent_id', 'name', 'is_active'], 'categories_deleted_parent_name_active_index');
            $table->dropIndex('categories_deleted_parent_name_index');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['deleted_at', 'parent_id', 'name'], 'categories_deleted_parent_name_index');
            $table->dropIndex('categories_deleted_parent_name_active_index');
        });
    }
};
