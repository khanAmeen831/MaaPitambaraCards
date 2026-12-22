<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_page', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->json('content');
            $table->string('image_path')->nullable();
        });

        DB::table('about_page')->insert([
            'id' => 1,
            'content' => json_encode([
                'story_label' => 'Our Story',
                'story_heading' => 'Weaving the Creativity...',
                'story_description' => 'Maa Pitambara Cards (mpc) is a dedicated corporate identity, printing, and promotional gifting studio serving schools, corporates, hospitals, and event organizers with unmatched quality and reliability.',
                'stats' => [
                    ['value' => '10+', 'label' => 'Years Experience'],
                    ['value' => '1,500+', 'label' => 'Happy Clients'],
                    ['value' => '5L+', 'label' => 'ID Cards Printed'],
                    ['value' => '99%', 'label' => 'On-Time Delivery'],
                ],
                'mission_heading' => 'Our Mission & Quality Promise',
                'mission_description' => 'Every badge holder, PVC ID card, satin lanyard, medal, keyring, and printed ceramic mug represents your organization’s pride. That’s why we inspect every batch for sharp typography, accurate Pantone matching, and durable finishing before packing.',
                'highlights' => [
                    'In-house graphic design & proofing team',
                    'Modern UV flatbed, thermal & sublimation presses',
                    'Reliable pan-India dispatch with safe packaging',
                ],
                'image_alt' => 'Maa Pitambara Cards logo',
                'image_caption' => 'Trusted partner for corporate branding, school identity kits, and customized promotional merchandise.',
            ], JSON_THROW_ON_ERROR),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('about_page');
    }
};
