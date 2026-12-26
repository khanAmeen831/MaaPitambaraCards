<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_enquiries', function (Blueprint $table): void {
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('customer_enquiries')->whereNull('email')->exists()) {
            throw new RuntimeException('Cannot require enquiry email while records without an email exist.');
        }

        Schema::table('customer_enquiries', function (Blueprint $table): void {
            $table->string('email')->nullable(false)->change();
        });
    }
};
