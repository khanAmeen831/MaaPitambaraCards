<?php

namespace App\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class TestimonialRepository
{
    public function section(): stdClass
    {
        return DB::table('testimonial_section')->where('id', 1)->firstOrFail();
    }

    public function testimonials(): Collection
    {
        return DB::table('testimonials')->orderBy('id')->get();
    }

    public function paginate(): LengthAwarePaginator
    {
        return DB::table('testimonials')->orderBy('id')->paginate(10);
    }

    public function find(int $id): stdClass
    {
        return DB::table('testimonials')->where('id', $id)->firstOrFail();
    }

    public function saveSection(array $data): void
    {
        $this->section();
        DB::table('testimonial_section')->where('id', 1)->update($data);
    }

    public function save(?int $id, array $data): void
    {
        if ($id === null) {
            DB::table('testimonials')->insert(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));

            return;
        }

        $this->find($id);
        DB::table('testimonials')->where('id', $id)->update(array_merge($data, ['updated_at' => now()]));
    }

    public function delete(int $id): void
    {
        $this->find($id);
        DB::table('testimonials')->where('id', $id)->delete();
    }
}
