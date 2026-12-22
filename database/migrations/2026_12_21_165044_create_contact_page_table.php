<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_page', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->json('content');
        });

        DB::table('contact_page')->insert([
            'id' => 1,
            'content' => json_encode([
                'hero_label' => 'Get in touch',
                'hero_heading' => 'Contact Us',
                'hero_description' => 'Have a question about bulk orders, artwork formats, or delivery timelines?',
                'business_heading' => 'Maa Pitambara Cards',
                'business_description' => 'Share your requirements with us using the form. For product-specific enquiries, use our quote form.',
                'bulk_heading' => 'Bulk Inquiries',
                'bulk_description' => 'Tell us about your printing or corporate gifting project.',
                'quote_link_text' => 'Open quote form',
                'form_heading' => 'Send a Message',
                'name_label' => 'Your name',
                'phone_label' => 'Phone number',
                'email_label' => 'Email address',
                'message_label' => 'Message',
                'submit_label' => 'Send Message',
                'map_heading' => 'Find Us on the Map',
                'map_description' => 'Map shows Indore, Madhya Pradesh, not the exact shop location.',
                'map_query' => 'Indore, Madhya Pradesh, India',
                'reach_heading' => 'Reach Us',
                'address' => 'Indore, Madhya Pradesh, India',
                'phone' => '+91 98260 12345',
                'email' => 'orders@maapitambaracards.com',
                'hours' => 'Mon–Sat: 9:30 AM – 7:30 PM',
            ], JSON_THROW_ON_ERROR),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_page');
    }
};
