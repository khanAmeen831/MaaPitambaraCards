<?php

namespace App\Repositories;

use App\Models\Category;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CategoryRepository
{
    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback, 3);
    }

    public function paginate(string $search): LengthAwarePaginator
    {
        $search = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
        $pattern = "%{$search}%";

        return Category::query()
            ->leftJoin('categories as parent_categories', 'categories.parent_id', '=', 'parent_categories.id')
            ->select('categories.*')
            ->with('parent')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($pattern) {
                $query->whereRaw("categories.name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("parent_categories.name LIKE ? ESCAPE '!'", [$pattern]);
            }))
            ->orderByRaw('COALESCE(parent_categories.name, categories.name)')
            ->orderByRaw('COALESCE(categories.parent_id, categories.id)')
            ->orderByRaw('CASE WHEN categories.parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('categories.name')
            ->orderBy('categories.id')
            ->paginate(10);
    }

    public function availableParents(?int $editingId): Collection
    {
        $existingParentId = $editingId ? Category::findOrFail($editingId)->parent_id : null;

        return Category::withTrashed()
            ->whereNull('parent_id')
            ->where(function ($query) use ($existingParentId) {
                $query->whereNull('deleted_at');
                if ($existingParentId !== null) {
                    $query->orWhereKey($existingParentId);
                }
            })
            ->when($editingId !== null, fn ($query) => $query->whereKeyNot($editingId))
            ->orderBy('name')
            ->get();
    }

    public function activeMainCategories(): Collection
    {
        return Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->orderBy('id')
            ->get();
    }

    public function activeSubcategories(?int $parentId): Collection
    {
        return Category::where('parent_id', $parentId)
            ->whereNotNull('parent_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->orderBy('id')
            ->get();
    }

    public function findOrFail(int $id, bool $lock = false): Category
    {
        return Category::query()->when($lock, fn ($query) => $query->lockForUpdate())->findOrFail($id);
    }

    public function findParentForUpdate(int $id): ?Category
    {
        return Category::withTrashed()->lockForUpdate()->find($id);
    }

    public function hasChildren(int $id): bool
    {
        return Category::withTrashed()->where('parent_id', $id)->exists();
    }

    public function create(array $attributes): Category
    {
        return Category::create($attributes);
    }

    public function update(Category $category, array $attributes): void
    {
        $category->update($attributes);
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}
