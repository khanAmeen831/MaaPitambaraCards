<?php

namespace App\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class WhyChooseUsRepository
{
    public function section(): stdClass
    {
        return DB::table('why_choose_us_section')->where('id', 1)->firstOrFail();
    }

    public function cards(): Collection
    {
        return DB::table('why_choose_us_cards')->orderBy('id')->get();
    }

    public function paginate(): LengthAwarePaginator
    {
        return DB::table('why_choose_us_cards')->orderBy('id')->paginate(10);
    }

    public function card(int $id): stdClass
    {
        return DB::table('why_choose_us_cards')->where('id', $id)->firstOrFail();
    }

    public function saveSection(array $data): void
    {
        $this->section();
        DB::table('why_choose_us_section')->where('id', 1)->update($data);
    }

    public function saveCard(?int $id, array $data): void
    {
        if ($id === null) {
            DB::table('why_choose_us_cards')->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));

            return;
        }

        $this->card($id);
        DB::table('why_choose_us_cards')->where('id', $id)->update(array_merge($data, ['updated_at' => now()]));
    }

    public function deleteCard(int $id): void
    {
        $this->card($id);
        DB::table('why_choose_us_cards')->where('id', $id)->delete();
    }
}
