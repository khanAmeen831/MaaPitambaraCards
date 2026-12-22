<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('why_choose_us_section', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('label', 100);
            $table->string('heading');
        });

        Schema::create('why_choose_us_cards', function (Blueprint $table): void {
            $table->id();
            $table->string('emoji', 32);
            $table->string('heading');
            $table->text('description');
            $table->timestamps();
        });

        DB::table('why_choose_us_section')->insert([
            'id' => 1,
            'label' => 'Trusted Quality',
            'heading' => 'Why Businesses Choose Maa Pitambara Cards',
        ]);
        DB::table('why_choose_us_cards')->insert([
            ['emoji' => '🎨', 'heading' => 'HD Color Accuracy', 'description' => 'Calibrated UV, offset & dye-sublimation printers ensure crisp logo colors every run.'],
            ['emoji' => '💰', 'heading' => 'Wholesale MOQ Pricing', 'description' => 'Direct factory pricing with generous tiered discounts for bulk corporate & school orders.'],
            ['emoji' => '🚀', 'heading' => 'Fast Turnaround', 'description' => 'Most standard ID card, lanyard, badge holder and mug orders dispatch within 2–4 days.'],
            ['emoji' => '✨', 'heading' => 'End-to-End Design', 'description' => 'Free layout proofing and artwork assistance before your batch hits the press.'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('why_choose_us_cards');
        Schema::dropIfExists('why_choose_us_section');
    }
};
