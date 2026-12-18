<?php

namespace App\Repositories;

use App\Models\Slider;
use Closure;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SliderRepository
{
    public function paginate(): LengthAwarePaginator
    {
        return Slider::with('category')->orderByDesc('id')->paginate(10);
    }

    public function findOrFail(int $id, bool $lock = false): Slider
    {
        return Slider::with('category')->when($lock, fn ($query) => $query->lockForUpdate())->findOrFail($id);
    }

    public function create(array $attributes): Slider
    {
        return Slider::create($attributes);
    }

    public function update(Slider $slider, array $attributes): void
    {
        $slider->update($attributes);
    }

    public function delete(Slider $slider): void
    {
        $slider->delete();
    }

    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback, 3);
    }
}
