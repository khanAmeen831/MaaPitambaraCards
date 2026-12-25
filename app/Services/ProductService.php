<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ProductService
{
    public function listing(string $search = ''): array
    {
        $this->authorize();

        return ['products' => app(ProductRepository::class)->paginate($search)];
    }

    public function form(string $categoryId = ''): array
    {
        $this->authorize();
        $categories = app(CategoryRepository::class);

        return [
            'categories' => $categories->activeMainCategories(),
            'subcategories' => $categories->activeSubcategories(ctype_digit($categoryId) ? (int) $categoryId : null),
        ];
    }

    public function nextSku(): string
    {
        $this->authorize();

        return app(ProductRepository::class)->nextSku();
    }

    public function show(int $id): array
    {
        $this->authorize();

        return ['product' => app(ProductRepository::class)->findOrFail($id)];
    }

    public function edit(int $id): array
    {
        $this->authorize();
        $product = app(ProductRepository::class)->findOrFail($id);

        return [
            'category_id' => (string) $product->category_id,
            'subcategory_id' => (string) $product->subcategory_id,
            'category_name' => $product->category->name,
            'subcategory_name' => $product->subcategory->name,
            'sku' => $product->sku,
            'name' => $product->name,
            'description' => $product->description,
            'specifications' => $product->specifications,
            'variants' => $product->variants ?? [],
            'options' => $product->options,
            'pricing_tiers' => $product->pricing_tiers,
            'images' => $product->images->map(fn ($image) => ['id' => $image->id, 'path' => $image->path])->all(),
        ];
    }

    public function save(?int $id, array $input): array
    {
        $this->authorize();
        $products = app(ProductRepository::class);
        if ($id === null && (! is_string($input['sku'] ?? null) || trim($input['sku']) === '')) {
            $input['sku'] = $products->nextSku();
        }
        foreach (['sku', 'name'] as $field) {
            if (isset($input[$field]) && is_string($input[$field])) {
                $input[$field] = trim($input[$field]);
            }
        }

        $data = Validator::make($input, [
            'category_id' => ['required', 'integer', 'min:1'],
            'subcategory_id' => ['required', 'integer', 'min:1'],
            'sku' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'specifications' => ['required', 'array', 'min:1'],
            'specifications.*' => ['required', 'array:label,value'],
            'specifications.*.label' => ['required', 'string', 'max:255'],
            'specifications.*.value' => ['required', 'string', 'max:1000'],
            'variants' => ['array'],
            'variants.*' => ['required', 'array:label,value'],
            'variants.*.label' => ['required', 'string', 'max:255'],
            'variants.*.value' => ['required', 'string', 'max:1000'],
            'options' => ['required', 'array', 'min:1'],
            'options.*' => ['required', 'string', 'max:255'],
            'pricing_tiers' => ['required', 'array', 'min:1'],
            'pricing_tiers.*' => ['required', 'array:slab,price,savings'],
            'pricing_tiers.*.slab' => ['required', 'string', 'max:255'],
            'pricing_tiers.*.price' => ['required', 'string', 'max:255'],
            'pricing_tiers.*.savings' => ['required', 'string', 'max:255'],
            'images' => ['array'],
            'images.*' => ['required', 'image', 'max:5120'],
            'removed_image_ids' => ['array'],
            'removed_image_ids.*' => ['integer', 'distinct', 'min:1'],
        ])->validate();

        $paths = [];
        try {
            foreach ($data['images'] ?? [] as $image) {
                $path = $image->storePublicly('products', 'public');
                if ($path === false) {
                    throw new RuntimeException('Unable to store a product image.');
                }
                $paths[] = $path;
            }

            $removedPaths = $products->transaction(function () use ($products, $id, $data, $paths): array {
                $categories = app(CategoryRepository::class);
                $category = $categories->findParentForUpdate((int) $data['category_id']);
                $subcategory = $categories->findParentForUpdate((int) $data['subcategory_id']);
                if (! $category || $category->trashed() || ! $category->is_active || $category->parent_id !== null) {
                    throw ValidationException::withMessages(['category_id' => 'Choose an active main category.']);
                }
                if (! $subcategory || $subcategory->trashed() || ! $subcategory->is_active || $subcategory->parent_id !== $category->id) {
                    throw ValidationException::withMessages(['subcategory_id' => 'Choose an active subcategory of the selected category.']);
                }
                if ($products->skuExists($data['sku'], $id)) {
                    throw ValidationException::withMessages(['sku' => 'This SKU has already been taken.']);
                }

                $product = $id === null ? null : $products->findOrFail($id, true);
                $removedIds = array_map('intval', $data['removed_image_ids'] ?? []);
                $existingImages = $product?->images;
                $removedImages = $existingImages?->whereIn('id', $removedIds);
                if (count($removedIds) !== ($removedImages?->count() ?? 0)) {
                    throw ValidationException::withMessages(['images' => 'One or more selected images are no longer available.']);
                }
                if (($existingImages?->count() ?? 0) - count($removedIds) + count($paths) < 1) {
                    throw ValidationException::withMessages(['images' => 'Add at least one product image.']);
                }

                $attributes = collect($data)->only(['category_id', 'subcategory_id', 'sku', 'name', 'description', 'specifications', 'options', 'pricing_tiers'])->all();
                $attributes['variants'] = array_values($data['variants'] ?? []);
                foreach (['specifications', 'options', 'pricing_tiers'] as $field) {
                    $attributes[$field] = array_values($attributes[$field]);
                }
                if ($product === null) {
                    $product = $products->create($attributes);
                } else {
                    $products->update($product, $attributes);
                    $products->removeImages($product, $removedIds);
                }
                $products->addImages($product, $paths);

                return $removedImages?->pluck('path')->all() ?? [];
            });
        } catch (Throwable $exception) {
            foreach ($paths as $path) {
                if (! Storage::disk('public')->delete($path)) {
                    Log::error('Failed to clean up product image after a save error.', ['path' => $path]);
                }
            }
            throw $exception;
        }

        $failed = false;
        foreach ($removedPaths as $path) {
            if (! Storage::disk('public')->delete($path)) {
                Log::error('Failed to remove product image.', ['path' => $path]);
                $failed = true;
            }
        }

        return [
            'message' => $failed ? 'Product saved, but some removed images could not be deleted.' : ($id === null ? 'Product created.' : 'Product updated.'),
            'warning' => $failed,
        ];
    }

    public function delete(int $id): array
    {
        $this->authorize();
        $products = app(ProductRepository::class);
        $products->delete($products->findOrFail($id));

        return ['message' => 'Product deleted.'];
    }

    private function authorize(): array
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }

        return [];
    }
}
