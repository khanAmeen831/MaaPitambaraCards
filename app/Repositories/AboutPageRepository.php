<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use stdClass;

class AboutPageRepository
{
    public function get(): stdClass
    {
        $page = DB::table('about_page')->where('id', 1)->firstOrFail();
        $page->content = json_decode($page->content, true, flags: JSON_THROW_ON_ERROR);

        return $page;
    }

    public function update(array $content, ?string $storyImagePath, ?string $imagePath): void
    {
        DB::table('about_page')->where('id', 1)->update([
            'content' => json_encode($content, JSON_THROW_ON_ERROR),
            'story_image_path' => $storyImagePath,
            'image_path' => $imagePath,
        ]);
    }
}
