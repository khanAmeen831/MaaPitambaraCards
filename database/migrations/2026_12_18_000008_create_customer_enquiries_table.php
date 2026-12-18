<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_enquiries', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 20)->index();
            $table->string('name');
            $table->string('phone', 40);
            $table->string('email');
            $table->json('details');
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_enquiries');
    }
};
