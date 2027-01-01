<?php

namespace App\Services\Customer;

use App\Repositories\Customer\CatalogRepository;
use App\Repositories\TestimonialRepository;
use App\Repositories\WhyChooseUsRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CatalogService
{
    public function home(): array
    {
        $catalog = app(CatalogRepository::class);
        $categories = $catalog->categories();

        return [
            'sliders' => $catalog->sliders(),
            'categories' => $categories,
            'subcategories' => $catalog->subcategories()->groupBy('parent_id'),
            'products' => $catalog->featuredProducts($categories)->groupBy('category_id'),
            'whyChooseUsSection' => app(WhyChooseUsRepository::class)->section(),
            'whyChooseUsCards' => app(WhyChooseUsRepository::class)->cards(),
            'testimonialSection' => app(TestimonialRepository::class)->section(),
            'testimonials' => app(TestimonialRepository::class)->testimonials(),
        ];
    }

    public function navigation(): array
    {
        $catalog = app(CatalogRepository::class);

        return ['categories' => $catalog->categories(), 'subcategories' => $catalog->subcategories()->groupBy('parent_id')];
    }

    public function listing(?int $categoryId, ?int $subcategoryId = null, string $search = ''): array
    {
        $catalog = app(CatalogRepository::class);
        $category = $categoryId ? $catalog->category($categoryId) : null;
        $search = trim($search);

        return [
            'category' => $category,
            'subcategory' => $category && $subcategoryId ? $catalog->subcategory($category->id, $subcategoryId) : null,
            'categories' => $catalog->categories(),
            'subcategories' => $category ? $catalog->subcategories($category->id) : collect(),
            'products' => $catalog->products($categoryId, 12, $subcategoryId, $search),
            'search' => $search,
        ];
    }

    public function show(int $id): array
    {
        $catalog = app(CatalogRepository::class);
        $product = $catalog->product($id);

        return [
            'product' => $product,
            'variantImages' => collect($product->variants ?? [])
                ->pluck('image')
                ->filter(fn ($path): bool => is_string($path) && $path !== '')
                ->unique()
                ->values(),
            'subcategoryRelatedProducts' => $catalog->subcategoryRelatedProducts($product),
            'relatedProducts' => $catalog->relatedProducts($product),
        ];
    }

    public function addToQuote(int $id, string $option, array $selectedVariants = []): array
    {
        $product = app(CatalogRepository::class)->product($id);
        $rules = [
            'option' => ['required', Rule::in($product->options)],
            'selectedVariants' => ['array'],
            'selectedVariants.*' => ['nullable', 'string', 'max:1000'],
        ];
        $messages = [];
        foreach (collect($product->variants ?? [])->pluck('label')->uniqueStrict() as $label) {
            $field = 'selectedVariants.'.bin2hex($label);
            $rules[$field] = ['required', 'string', 'max:1000'];
            $messages[$field.'.required'] = "Choose a value for {$label}.";
        }
        Validator::make(['option' => $option, 'selectedVariants' => $selectedVariants], $rules, $messages)->validate();

        $variants = [];
        foreach ($selectedVariants as $labelKey => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $variant = collect($product->variants ?? [])->first(
                fn (array $candidate): bool => bin2hex($candidate['label']) === (string) $labelKey && $candidate['value'] === $value
            );
            if ($variant === null) {
                throw ValidationException::withMessages(['selectedVariants' => 'A selected variant is no longer available. Please choose again.']);
            }
            $variants[] = ['label' => $variant['label'], 'value' => $variant['value']];
        }

        $cart = session('customer_quote_cart', []);
        $cart[$id] = ['id' => $id, 'option' => $option, 'variants' => $variants];
        session(['customer_quote_cart' => $cart]);

        return ['message' => 'Product added to your quote list.'];
    }

    public function quoteItems(): array
    {
        $cart = session('customer_quote_cart', []);
        $products = app(CatalogRepository::class)->productsByIds(array_keys($cart))->keyBy('id');
        $items = [];
        foreach ($cart as $id => $item) {
            $product = $products->get($id);
            $selectedVariants = collect($item['variants'] ?? []);
            $productVariants = collect($product?->variants ?? []);
            $items[] = [
                'id' => $id,
                'name' => $product?->name ?? 'Unavailable product',
                'sku' => $product?->sku,
                'option' => $item['option'],
                'variants' => $item['variants'] ?? [],
                'available' => $product !== null
                    && in_array($item['option'], $product->options, true)
                    && $selectedVariants->count() === $productVariants->pluck('label')->uniqueStrict()->count()
                    && $selectedVariants->pluck('label')->uniqueStrict()->count() === $selectedVariants->count()
                    && $selectedVariants->every(fn (array $variant): bool => $productVariants
                        ->contains(fn (array $candidate): bool => $candidate['label'] === $variant['label'] && $candidate['value'] === $variant['value'])),
            ];
        }

        return ['items' => $items];
    }

    public function removeFromQuote(int $id): array
    {
        $cart = session('customer_quote_cart', []);
        unset($cart[$id]);
        session(['customer_quote_cart' => $cart]);

        return [];
    }
}
