<?php

namespace App\Repositories;

use App\Models\CareerOpening;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CareerOpeningRepository
{
    public function publicOpenings(): Collection
    {
        return CareerOpening::query()
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    public function paginate(): LengthAwarePaginator
    {
        return CareerOpening::query()->orderByDesc('id')->paginate(10);
    }

    public function findOrFail(int $id): CareerOpening
    {
        return CareerOpening::query()->findOrFail($id);
    }

    public function create(array $attributes): CareerOpening
    {
        return CareerOpening::create($attributes);
    }

    public function update(CareerOpening $careerOpening, array $attributes): void
    {
        $careerOpening->update($attributes);
    }

    public function delete(CareerOpening $careerOpening): void
    {
        $careerOpening->delete();
    }
}
