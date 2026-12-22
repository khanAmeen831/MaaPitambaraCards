<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class ContactPageRepository
{
    public function get(): array
    {
        $content = DB::table('contact_page')->where('id', 1)->firstOrFail()->content;

        return json_decode($content, true, flags: JSON_THROW_ON_ERROR);
    }

    public function update(array $content): void
    {
        DB::table('contact_page')->where('id', 1)->update([
            'content' => json_encode($content, JSON_THROW_ON_ERROR),
        ]);
    }
}
