<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class LegalPagesRepository
{
    /**
     * @return array{terms_content: string, privacy_content: string}
     */
    public function get(): array
    {
        $pages = DB::table('legal_pages')->where('id', 1)->firstOrFail();

        return [
            'terms_content' => $pages->terms_content,
            'privacy_content' => $pages->privacy_content,
        ];
    }

    /**
     * @param  array{terms_content: string, privacy_content: string}  $content
     */
    public function update(array $content): void
    {
        DB::table('legal_pages')->where('id', 1)->update($content);
    }
}
