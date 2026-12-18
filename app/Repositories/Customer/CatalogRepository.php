<?php

namespace App\Repositories\Customer;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CatalogRepository
{
    public function categories(): Collection
    {
        return Category::whereNull('parent_id')->where('is_active', true)->orderBy('name')->get();
    }

    public function category(int $id): Category
    {
        return Category::whereNull('parent_id')->where('is_active', true)->findOrFail($id);
    }

    public function subcategories(): Collection
    {
        return Category::whereNotNull('parent_id')->where('is_active', true)
            ->whereHas('parent', fn (Builder $query) => $query
                ->whereNull('deleted_at')->whereNull('parent_id')->where('is_active', true))
            ->orderBy('name')->get();
    }

    public function subcategory(int $categoryId, int $id): Category
    {
        return Category::where('parent_id', $categoryId)->where('is_active', true)->findOrFail($id);
    }

    public function sliders(): Collection
    {
        return Slider::whereHas('category', fn (Builder $query) => $query
            ->whereNull('categories.deleted_at')->whereNull('parent_id')->where('is_active', true))
            ->orderByDesc('id')->get();
    }

    public function products(?int $categoryId = null, int $perPage = 12, ?int $subcategoryId = null): LengthAwarePaginator
    {
        return $this->visibleProducts()->when($categoryId, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($subcategoryId, fn (Builder $query) => $query->where('subcategory_id', $subcategoryId))
            ->orderByDesc('id')->paginate($perPage);
    }

    public function product(int $id): Product
    {
        return $this->visibleProducts()->findOrFail($id);
    }

    public function productsByIds(array $ids): Collection
    {
        return $this->visibleProducts()->whereKey($ids)->get();
    }

    private function visibleProducts(): Builder
    {
        return Product::query()->with(['category', 'subcategory', 'images'])
            ->whereHas('category', fn (Builder $query) => $query
                ->whereNull('categories.deleted_at')->whereNull('parent_id')->where('is_active', true))
            ->whereHas('subcategory', fn (Builder $query) => $query
                ->whereNull('categories.deleted_at')->where('is_active', true)
                ->whereColumn('categories.parent_id', 'products.category_id'));
    }
}
