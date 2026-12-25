<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class ContactPageRepository
{
    private const DEFAULT_SOCIAL_LINKS = [
        'facebook_url' => '',
        'instagram_url' => '',
        'youtube_url' => '',
        'linkedin_url' => '',
        'whatsapp_url' => '',
        'google_maps_url' => '',
    ];

    public function get(): array
    {
        $content = DB::table('contact_page')->where('id', 1)->firstOrFail()->content;

        return array_replace(
            self::DEFAULT_SOCIAL_LINKS,
            json_decode($content, true, flags: JSON_THROW_ON_ERROR),
        );
    }

    public function update(array $content): void
    {
        DB::table('contact_page')->where('id', 1)->update([
            'content' => json_encode($content, JSON_THROW_ON_ERROR),
        ]);
    }
}
