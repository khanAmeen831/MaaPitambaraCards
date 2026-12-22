<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonial_section', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('label', 100);
            $table->string('heading');
            $table->text('description');
        });

        Schema::create('testimonials', function (Blueprint $table): void {
            $table->id();
            $table->text('quote');
            $table->string('client_name');
            $table->string('organization');
            $table->timestamps();
        });

        DB::table('testimonial_section')->insert([
            'id' => 1,
            'label' => 'Client Stories',
            'heading' => 'What Our Clients Say',
            'description' => 'Sample testimonials shown below. Replace them with feedback from your clients.',
        ]);
        DB::table('testimonials')->insert([
            ['quote' => 'The ID cards looked professional and the entire process was easy from start to finish.', 'client_name' => 'Client name', 'organization' => 'Company / Organization'],
            ['quote' => 'Our printed stationery brought a consistent, polished look to our business.', 'client_name' => 'Client name', 'organization' => 'Company / Organization'],
            ['quote' => 'The custom gifts were a thoughtful addition to our event and our team loved them.', 'client_name' => 'Client name', 'organization' => 'Company / Organization'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('testimonial_section');
    }
};
