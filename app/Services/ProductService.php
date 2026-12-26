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

        $existingVariants = $id === null ? [] : ($products->findOrFail($id)->variants ?? []);
        $rules = [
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
            'variants.*' => ['required', 'array:label,value,image'],
            'variants.*.label' => ['required', 'string', 'max:255'],
            'variants.*.value' => ['required', 'string', 'max:1000'],
            'variants.*.image' => ['nullable', 'string', 'max:2048'],
            'variantImages' => ['array'],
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
        ];
        foreach (is_array($input['variants'] ?? null) ? $input['variants'] : [] as $key => $variant) {
            if ((! is_int($key) && ! ctype_digit((string) $key)) || ! is_array($variant)) {
                continue;
            }

            $existingVariant = $existingVariants[$key] ?? null;
            $isUnchangedVariant = is_array($existingVariant)
                && ($existingVariant['label'] ?? null) === ($variant['label'] ?? null)
                && ($existingVariant['value'] ?? null) === ($variant['value'] ?? null);
            $rules["variantImages.$key"] = $isUnchangedVariant
                ? ['nullable', 'image', 'max:5120']
                : ['required', 'image', 'max:5120'];
        }

        $data = Validator::make($input, $rules)->validate();
        foreach (array_keys($data['variantImages'] ?? []) as $key) {
            if (! array_key_exists($key, $data['variants'] ?? [])) {
                throw ValidationException::withMessages(['variantImages' => 'Remove images for deleted variants before saving.']);
            }
        }

        $paths = [];
        $imagePaths = [];
        $variantImagePaths = [];
        try {
            foreach ($data['images'] ?? [] as $image) {
                $path = $image->storePublicly('products', 'public');
                if ($path === false) {
                    throw new RuntimeException('Unable to store a product image.');
                }
                $imagePaths[] = $path;
                $paths[] = $path;
            }

            foreach ($data['variantImages'] ?? [] as $key => $image) {
                if ($image === null) {
                    continue;
                }
                $path = $image->storePublicly('products', 'public');
                if ($path === false) {
                    throw new RuntimeException('Unable to store a variant image.');
                }
                $variantImagePaths[$key] = $path;
                $paths[] = $path;
            }

            $removedPaths = $products->transaction(function () use ($products, $id, $data, $imagePaths, $variantImagePaths): array {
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

                $existingVariants = $product?->variants ?? [];
                $variantAttributes = [];
                foreach ($data['variants'] ?? [] as $key => $variant) {
                    $existingVariant = $existingVariants[$key] ?? null;
                    $isUnchangedVariant = is_array($existingVariant)
                        && ($existingVariant['label'] ?? null) === $variant['label']
                        && ($existingVariant['value'] ?? null) === $variant['value'];
                    if (! $isUnchangedVariant && ! isset($variantImagePaths[$key])) {
                        throw ValidationException::withMessages(["variantImages.$key" => 'Upload an image for each new or changed variant.']);
                    }

                    $imagePath = $variantImagePaths[$key] ?? ($isUnchangedVariant ? ($existingVariant['image'] ?? null) : null);
                    $variantAttributes[] = ['label' => $variant['label'], 'value' => $variant['value']];
                    if (is_string($imagePath) && $imagePath !== '') {
                        $variantAttributes[array_key_last($variantAttributes)]['image'] = $imagePath;
                    }
                }
                $hasProductImage = ($existingImages?->count() ?? 0) - count($removedIds) + count($imagePaths) > 0;
                $hasVariantImage = collect($variantAttributes)->contains(
                    fn (array $variant): bool => is_string($variant['image'] ?? null) && $variant['image'] !== '',
                );
                if (! $hasProductImage && ! $hasVariantImage) {
                    throw ValidationException::withMessages(['images' => 'Add at least one product image or variant image.']);
                }

                $oldVariantImagePaths = collect($existingVariants)->pluck('image')
                    ->filter(fn ($path): bool => is_string($path) && $path !== '')->unique();
                $keptVariantImagePaths = collect($variantAttributes)->pluck('image')
                    ->filter(fn ($path): bool => is_string($path) && $path !== '')->unique();
                $removedVariantPaths = $oldVariantImagePaths->diff($keptVariantImagePaths)->values()->all();

                $attributes = collect($data)->only(['category_id', 'subcategory_id', 'sku', 'name', 'description', 'specifications', 'options', 'pricing_tiers'])->all();
                $attributes['variants'] = $variantAttributes;
                foreach (['specifications', 'options', 'pricing_tiers'] as $field) {
                    $attributes[$field] = array_values($attributes[$field]);
                }
                if ($product === null) {
                    $product = $products->create($attributes);
                } else {
                    $products->update($product, $attributes);
                    $products->removeImages($product, $removedIds);
                }
                $products->addImages($product, $imagePaths);

                return array_values(array_unique(array_merge($removedImages?->pluck('path')->all() ?? [], $removedVariantPaths)));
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
        $product = $products->findOrFail($id);
        $imagePaths = $product->images->pluck('path')
            ->merge(collect($product->variants ?? [])->pluck('image'))
            ->filter(fn ($path): bool => is_string($path) && $path !== '')
            ->unique();
        $products->delete($product);

        $failed = false;
        foreach ($imagePaths as $path) {
            if (! Storage::disk('public')->delete($path)) {
                Log::error('Failed to remove deleted product image.', ['path' => $path]);
                $failed = true;
            }
        }

        return [
            'message' => $failed ? 'Product deleted, but some images could not be removed.' : 'Product deleted.',
            'warning' => $failed,
        ];
    }

    private function authorize(): array
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }

        return [];
    }
}
