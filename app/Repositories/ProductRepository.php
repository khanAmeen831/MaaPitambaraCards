<?php

namespace App\Repositories;

use App\Models\Product;
use Closure;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    public function paginate(): LengthAwarePaginator
    {
        return Product::with(['category', 'subcategory', 'images'])->orderByDesc('id')->paginate(10);
    }

    public function findOrFail(int $id, bool $lock = false): Product
    {
        return Product::with(['category', 'subcategory', 'images'])
            ->when($lock, fn ($query) => $query->lockForUpdate())
            ->findOrFail($id);
    }

    public function create(array $attributes): Product
    {
        return Product::create($attributes);
    }

    public function skuExists(string $sku, ?int $exceptId): bool
    {
        return Product::withTrashed()
            ->where('sku', $sku)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->exists();
    }

    public function update(Product $product, array $attributes): void
    {
        $product->update($attributes);
    }

    public function addImages(Product $product, array $paths): void
    {
        foreach ($paths as $path) {
            $product->images()->create(['path' => $path]);
        }
    }

    public function removeImages(Product $product, array $ids): void
    {
        $product->images()->whereIn('id', $ids)->delete();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback, 3);
    }
}
