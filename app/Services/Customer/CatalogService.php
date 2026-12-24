<?php

namespace App\Services\Customer;

use App\Repositories\Customer\CatalogRepository;
use App\Repositories\TestimonialRepository;
use App\Repositories\WhyChooseUsRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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

    public function listing(?int $categoryId, ?int $subcategoryId = null): array
    {
        $catalog = app(CatalogRepository::class);
        $category = $categoryId ? $catalog->category($categoryId) : null;

        return [
            'category' => $category,
            'subcategory' => $category && $subcategoryId ? $catalog->subcategory($category->id, $subcategoryId) : null,
            'categories' => $catalog->categories(),
            'products' => $catalog->products($categoryId, 12, $subcategoryId),
        ];
    }

    public function show(int $id): array
    {
        $catalog = app(CatalogRepository::class);
        $product = $catalog->product($id);

        return ['product' => $product, 'relatedProducts' => $catalog->relatedProducts($product)];
    }

    public function addToQuote(int $id, string $option): array
    {
        $product = app(CatalogRepository::class)->product($id);
        Validator::make(['option' => $option], ['option' => ['required', Rule::in($product->options)]])->validate();
        $cart = session('customer_quote_cart', []);
        $cart[$id] = ['id' => $id, 'option' => $option];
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
            $items[] = [
                'id' => $id,
                'name' => $product?->name ?? 'Unavailable product',
                'option' => $item['option'],
                'available' => $product !== null && in_array($item['option'], $product->options, true),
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
