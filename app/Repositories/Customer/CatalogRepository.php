<?php

namespace App\Repositories\Customer;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    public function subcategories(?int $categoryId = null): Collection
    {
        return Category::whereNotNull('parent_id')->where('is_active', true)
            ->when($categoryId !== null, fn (Builder $query) => $query->where('parent_id', $categoryId))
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

    public function products(?int $categoryId = null, int $perPage = 12, ?int $subcategoryId = null, string $search = ''): LengthAwarePaginator
    {
        return $this->visibleProducts()->when($categoryId, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($subcategoryId, fn (Builder $query) => $query->where('subcategory_id', $subcategoryId))
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where('products.name', 'like', $term)
                    ->orWhere('products.sku', 'like', $term)
                    ->orWhereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('categories.name', 'like', $term))
                    ->orWhereHas('subcategory', fn (Builder $subcategoryQuery) => $subcategoryQuery->where('categories.name', 'like', $term));
            }))
            ->orderBy(Category::select('name')->whereColumn('categories.id', 'products.subcategory_id'))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function featuredProducts(Collection $categories): \Illuminate\Support\Collection
    {
        $categories->load(['products' => function (HasMany $query): void {
            $this->constrainVisibleProducts($query);
            $query->with(['category', 'subcategory', 'images'])->inRandomOrder()->limit(6);
        }]);

        return $categories->flatMap(fn (Category $category) => $category->products)->shuffle();
    }

    public function product(int $id): Product
    {
        return $this->visibleProducts()->findOrFail($id);
    }

    public function relatedProducts(Product $product): Collection
    {
        return $this->visibleProducts()
            ->where('category_id', $product->category_id)
            ->where('subcategory_id', '!=', $product->subcategory_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();
    }

    public function subcategoryRelatedProducts(Product $product): Collection
    {
        return $this->visibleProducts()
            ->where('subcategory_id', $product->subcategory_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();
    }

    public function productsByIds(array $ids): Collection
    {
        return $this->visibleProducts()->whereKey($ids)->get();
    }

    private function visibleProducts(): Builder
    {
        $query = Product::query()->with(['category', 'subcategory', 'images']);
        $this->constrainVisibleProducts($query);

        return $query;
    }

    private function constrainVisibleProducts(Builder|HasMany $query): void
    {
        $query->whereHas('category', fn (Builder $query) => $query
            ->whereNull('categories.deleted_at')->whereNull('parent_id')->where('is_active', true))
            ->whereHas('subcategory', fn (Builder $query) => $query
                ->whereNull('categories.deleted_at')->where('is_active', true)
                ->whereColumn('categories.parent_id', 'products.category_id'));
    }
}
