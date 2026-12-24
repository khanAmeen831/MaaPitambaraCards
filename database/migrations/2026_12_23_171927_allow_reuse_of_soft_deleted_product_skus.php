<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_sku_unique');
            $table->string('active_sku', 100)
                ->nullable()
                ->virtualAs('CASE WHEN deleted_at IS NULL THEN sku ELSE NULL END');
            $table->unique('active_sku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasDuplicateSkus = DB::table('products')
            ->select('sku')
            ->groupBy('sku')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasDuplicateSkus) {
            throw new RuntimeException('Cannot restore the all-products SKU constraint while duplicate SKUs exist.');
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_active_sku_unique');
            $table->dropColumn('active_sku');
            $table->unique('sku');
        });
    }
};
