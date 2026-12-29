<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class DisclaimerPageRepository
{
    public function get(): string
    {
        return DB::table('disclaimer_page')->where('id', 1)->firstOrFail()->content;
    }

    public function update(string $content): void
    {
        DB::table('disclaimer_page')->where('id', 1)->update(['content' => $content]);
    }
}
