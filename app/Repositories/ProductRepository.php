<?php

namespace App\Repositories;

use App\Models\Product;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    private const AUTO_SKU_PREFIX = 'MPC-ID-000';

    public function paginate(string $search = ''): LengthAwarePaginator
    {
        $search = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim($search));
        $pattern = "%{$search}%";

        return Product::with(['category', 'subcategory', 'images'])
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($pattern): void {
                $query->whereRaw("products.name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("products.sku LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('category', fn (Builder $categoryQuery) => $categoryQuery->whereRaw("categories.name LIKE ? ESCAPE '!'", [$pattern]))
                    ->orWhereHas('subcategory', fn (Builder $subcategoryQuery) => $subcategoryQuery->whereRaw("categories.name LIKE ? ESCAPE '!'", [$pattern]));
            }))
            ->orderByDesc('id')
            ->paginate(10);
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

    public function nextSku(): string
    {
        $usedNumbers = [];
        foreach (Product::query()->where('sku', 'like', self::AUTO_SKU_PREFIX.'%')->pluck('sku') as $sku) {
            if (preg_match('/\AMPC-ID-000(\d+)\z/i', $sku, $matches) === 1) {
                $usedNumbers[(int) $matches[1]] = true;
            }
        }

        $nextNumber = 1;
        while (isset($usedNumbers[$nextNumber])) {
            $nextNumber++;
        }

        return self::AUTO_SKU_PREFIX.$nextNumber;
    }

    public function skuExists(string $sku, ?int $exceptId): bool
    {
        return Product::query()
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
