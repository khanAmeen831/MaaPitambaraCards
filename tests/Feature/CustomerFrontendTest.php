<?php

namespace Tests\Feature;

use App\Livewire\Admin\QuoteInquiries;
use App\Livewire\Customer\Career;
use App\Livewire\Customer\Contact;
use App\Livewire\Customer\ProductDetails;
use App\Livewire\Customer\Quote;
use App\Mail\CustomerEnquirySubmitted;
use App\Models\Admin;
use App\Models\CareerOpening;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\Slider;
use App\Services\Customer\CatalogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerFrontendTest extends TestCase
{
    use RefreshDatabase;

    private function product(): Product
    {
        $category = Category::create(['name' => 'Cards', 'is_active' => true]);
        $subcategory = Category::create(['name' => 'Identity', 'parent_id' => $category->id, 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id, 'subcategory_id' => $subcategory->id,
            'sku' => 'CARD-1', 'name' => 'Custom card', 'description' => 'Printed card',
            'specifications' => [['label' => 'Material', 'value' => 'PVC']],
            'options' => ['Portrait', 'Landscape'],
            'pricing_tiers' => [['slab' => '100+', 'price' => 'Quote', 'savings' => 'Bulk']],
        ]);
        $product->images()->create(['path' => 'products/card.jpg']);

        return $product;
    }

    public function test_customer_pages_and_live_catalog_show_available_data(): void
    {
        $product = $this->product();
        Slider::create(['category_id' => $product->category_id, 'label' => 'New', 'heading' => 'Our cards', 'sub_heading' => 'Printed for you', 'button_text' => 'Explore', 'image_path' => 'sliders/card.jpg']);
        $this->get(route('customer.home'))->assertOk()->assertSee('Our cards')->assertSee('Custom card')
            ->assertSee('src="/storage/sliders/card.jpg"', false)->assertSee('src="/storage/products/card.jpg"', false);
        $this->get(route('customer.categories.show', $product->category_id))
            ->assertOk()
            ->assertSee('Custom card')
            ->assertSee('SKU: CARD-1', false)
            ->assertDontSee('Printed card')
            ->assertSee('grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6', false);
        $this->get(route('customer.products.show', $product->id))->assertOk()->assertSee('Material')->assertSee('Portrait')->assertSee('Bulk')
            ->assertSee('src="/storage/products/card.jpg"', false);
        foreach (['about', 'customers', 'services.id', 'services.stationery', 'services.promo', 'contact', 'career', 'quote', 'catalog'] as $name) {
            $this->get(route('customer.'.$name))->assertOk();
        }
        $product->subcategory->update(['is_active' => false]);
        $this->get(route('customer.catalog'))->assertDontSee('Custom card');
        $this->get(route('customer.products.show', $product->id))->assertNotFound();
        $product->category->delete();
        $this->get(route('customer.home'))->assertDontSee('Our cards');
        $this->get(route('customer.categories.show', $product->category_id))->assertNotFound();
    }

    public function test_customer_showcase_loops_through_all_clients(): void
    {
        foreach (range(1, 10) as $clientNumber) {
            Client::factory()->create([
                'name' => 'Client '.$clientNumber,
                'specification' => 'Project '.$clientNumber,
            ]);
        }

        $response = $this->get(route('customer.customers'))
            ->assertOk()
            ->assertSee('customer-clients__track--loop', false)
            ->assertSee('customerClientsSlider(10, 5)', false)
            ->assertSee('Next customers', false)
            ->assertSee('Client 10')
            ->assertSee('Project 10');

        foreach (range(1, 10) as $clientNumber) {
            $response->assertSee('Client '.$clientNumber)
                ->assertSee('Project '.$clientNumber);
        }

        $this->assertSame(10, substr_count($response->getContent(), 'wire:key="client-original-'));
        $this->assertSame(5, substr_count($response->getContent(), 'wire:key="client-before-'));
        $this->assertSame(5, substr_count($response->getContent(), 'wire:key="client-after-'));
    }

    public function test_customer_pages_include_the_accessible_theme_switch_and_assets(): void
    {
        $product = $this->product();

        foreach ([route('customer.home'), route('customer.categories.show', $product->category_id), route('customer.contact')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('data-theme-toggle aria-label="Dark mode" aria-pressed="false"', false)
                ->assertSee('src="'.asset('customer/theme.js').'"', false)
                ->assertSee('href="'.asset('customer/theme.css').'"', false);
        }
    }

    public function test_navigation_shows_active_categories_and_subcategories_and_filters_products(): void
    {
        $product = $this->product();
        $other = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        $hidden = Category::create(['name' => 'Hidden submenu', 'parent_id' => $product->category_id, 'is_active' => false]);
        $inactiveParent = Category::create(['name' => 'Inactive parent', 'is_active' => false]);
        $inactiveParentChild = Category::create(['name' => 'Inactive parent child', 'parent_id' => $inactiveParent->id, 'is_active' => true]);
        $otherProduct = $product->replicate();
        $otherProduct->fill(['sku' => 'CARD-2', 'name' => 'Accessory product', 'subcategory_id' => $other->id])->save();
        $url = route('customer.subcategories.show', [$product->category_id, $product->subcategory_id]);

        $response = $this->get(route('customer.about'))->assertOk()
            ->assertSee($url)->assertSee('Identity')->assertDontSee($hidden->name)->assertDontSee($inactiveParentChild->name);
        $this->assertMatchesRegularExpression('/aria-current="page"\s+class="text-brandOrange font-semibold">About Us/', $response->getContent());
        $this->get($url)->assertOk()->assertSee('Custom card')->assertDontSee('Accessory product');
        $this->get(route('customer.subcategories.show', [$product->category_id, $inactiveParentChild->id]))->assertNotFound();
        $other->update(['is_active' => false]);
        $this->get(route('customer.subcategories.show', [$product->category_id, $other->id]))->assertNotFound();
        $product->subcategory->delete();
        $this->get(route('customer.subcategories.show', [$product->category_id, $product->subcategory_id]))->assertNotFound();
    }

    public function test_catalog_shows_only_the_selected_categorys_active_subcategories(): void
    {
        $product = $this->product();
        $other = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        Category::create(['name' => 'Hidden', 'parent_id' => $product->category_id, 'is_active' => false]);
        $deleted = Category::create(['name' => 'Deleted', 'parent_id' => $product->category_id, 'is_active' => true]);
        $deleted->delete();
        $anotherCategory = Category::create(['name' => 'Gifts', 'is_active' => true]);
        Category::create(['name' => 'Mugs', 'parent_id' => $anotherCategory->id, 'is_active' => true]);

        $response = $this->get(route('customer.categories.show', $product->category_id))->assertOk();

        $this->assertMatchesRegularExpression('/<nav aria-label="Subcategories".*?<\/nav>/s', $response->getContent());
        preg_match('/<nav aria-label="Subcategories".*?<\/nav>/s', $response->getContent(), $matches);
        $this->assertStringContainsString(route('customer.subcategories.show', [$product->category_id, $product->subcategory_id]), $matches[0]);
        $this->assertStringContainsString(route('customer.subcategories.show', [$product->category_id, $other->id]), $matches[0]);
        $this->assertStringNotContainsString('Hidden', $matches[0]);
        $this->assertStringNotContainsString('Deleted', $matches[0]);
        $this->assertStringNotContainsString('Mugs', $matches[0]);
        $this->assertMatchesRegularExpression('/aria-current="page"[^>]*>All Cards<\/a>/', $matches[0]);
        $this->get(route('customer.catalog'))->assertOk()->assertDontSee('aria-label="Subcategories"', false);
        $otherResponse = $this->get(route('customer.categories.show', $anotherCategory->id))->assertOk();
        $this->assertMatchesRegularExpression('/<nav aria-label="Subcategories"[^>]*>.*?Mugs.*?<\/nav>/s', $otherResponse->getContent());
    }

    public function test_subcategory_navigation_keeps_the_selected_subcategory_and_filters_products(): void
    {
        $product = $this->product();
        $other = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        $product->replicate()->fill(['sku' => 'CARD-2', 'name' => 'Accessory product', 'subcategory_id' => $other->id])->save();
        $url = route('customer.subcategories.show', [$product->category_id, $product->subcategory_id]);

        $response = $this->get($url)->assertOk()->assertSee('Custom card')->assertDontSee('Accessory product');

        $this->assertMatchesRegularExpression('/<nav aria-label="Subcategories".*?<\/nav>/s', $response->getContent());
        preg_match('/<nav aria-label="Subcategories".*?<\/nav>/s', $response->getContent(), $matches);
        $this->assertMatchesRegularExpression('/aria-current="page"[^>]*>Identity<\/a>/', $matches[0]);
        $this->assertStringContainsString(route('customer.categories.show', $product->category_id), $matches[0]);
        $this->assertStringContainsString(route('customer.subcategories.show', [$product->category_id, $other->id]), $matches[0]);

        $this->get(route('customer.categories.show', ['categoryId' => $product->category_id, 'search' => 'card']))
            ->assertOk()
            ->assertSee(route('customer.subcategories.show', ['categoryId' => $product->category_id, 'subcategoryId' => $other->id, 'search' => 'card']), false);
    }

    public function test_catalog_products_are_sorted_by_subcategory_name_before_pagination(): void
    {
        $product = $this->product();
        $earlierSubcategory = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        for ($i = 1; $i <= 11; $i++) {
            $product->replicate()->fill(['sku' => 'IDENTITY-'.$i, 'name' => 'Identity product '.$i])->save();
        }
        $product->replicate()->fill([
            'subcategory_id' => $earlierSubcategory->id, 'sku' => 'ACCESSORY-1', 'name' => 'Accessory product',
        ])->save();

        foreach ([route('customer.catalog'), route('customer.categories.show', $product->category_id)] as $url) {
            $this->get($url)->assertOk()->assertSee('Accessory product')->assertDontSee('Custom card');
            $this->get($url.'?page=2')->assertOk()->assertSee('Custom card')->assertDontSee('Accessory product');
        }
    }

    public function test_footer_lists_active_main_categories_with_links_to_category_pages(): void
    {
        $category = Category::create(['name' => 'Cards', 'is_active' => true]);
        $subcategory = Category::create(['name' => 'Business Cards', 'parent_id' => $category->id, 'is_active' => true]);
        $inactiveCategory = Category::create(['name' => 'Inactive', 'is_active' => false]);
        $deletedCategory = Category::create(['name' => 'Deleted', 'is_active' => true]);
        $deletedCategory->delete();

        $this->get(route('customer.about'))
            ->assertOk()
            ->assertSeeInOrder([
                'Categories</h2>',
                'href="'.route('customer.categories.show', $category->id).'"',
                '>Cards</a>',
            ], false)
            ->assertDontSee('href="'.route('customer.categories.show', $subcategory->id).'"', false)
            ->assertDontSee('href="'.route('customer.categories.show', $inactiveCategory->id).'"', false)
            ->assertDontSee('href="'.route('customer.categories.show', $deletedCategory->id).'"', false);
    }

    public function test_footer_quick_links_list_only_the_legal_pages(): void
    {
        $this->get(route('customer.home'))
            ->assertOk()
            ->assertSeeInOrder([
                'Quick Links</h2>',
                'href="'.route('customer.privacy').'"',
                'Privacy Policy',
                'href="'.route('customer.refund').'"',
                'Refund &amp; Cancellation Policy',
                'href="'.route('customer.shipping').'"',
                'Shipping / Delivery Policy',
                'href="'.route('customer.disclaimer').'"',
                'Disclaimer',
                'href="'.route('customer.terms').'"',
                'Terms &amp; Conditions',
            ], false);
    }

    public function test_product_without_images_shows_a_placeholder_instead_of_an_image_viewer(): void
    {
        $product = $this->product();
        $product->images()->delete();

        $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertSee('Image unavailable')
            ->assertDontSee('View full image');
    }

    public function test_product_variants_are_hidden_when_missing_and_escaped_when_present(): void
    {
        $product = $this->product();

        $this->get(route('customer.products.show', $product->id))
            ->assertOk()->assertDontSee('product-variants-heading', false);

        $product->update(['variants' => [['label' => '<Color>', 'value' => '<Red>']]]);

        $this->get(route('customer.products.show', $product->id))
            ->assertOk()->assertSee('product-variants-heading', false)
            ->assertSee('&lt;Color&gt;', false)->assertSee('&lt;Red&gt;', false)
            ->assertDontSee('<Color>', false)->assertDontSee('<Red>', false);
    }

    public function test_variant_selection_exposes_its_image_to_the_product_gallery(): void
    {
        $product = $this->product();
        $product->update(['variants' => [
            ['label' => 'Color', 'value' => 'Red', 'image' => 'products/card-red.jpg'],
            ['label' => 'Color', 'value' => 'Blue', 'image' => 'products/card-blue.jpg'],
        ]]);

        $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertSee('variant-image-selected', false)
            ->assertSee('data-variant-image="/storage/products/card-red.jpg"', false)
            ->assertSee('data-variant-image="/storage/products/card-blue.jpg"', false)
            ->assertSee('x-show="variantImage === $el.dataset.variantImage"', false);
    }

    public function test_product_details_show_only_other_visible_products_in_the_same_category(): void
    {
        $product = $this->product();
        $sameSubcategoryProduct = $product->replicate()->fill([
            'sku' => 'SAME-SUBCATEGORY', 'name' => 'Same subcategory product',
        ]);
        $sameSubcategoryProduct->save();

        $otherSubcategory = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        $related = $product->replicate()->fill([
            'sku' => 'RELATED', 'name' => 'Related accessory', 'subcategory_id' => $otherSubcategory->id,
            'description' => 'Related product details should not appear in the card.',
            'pricing_tiers' => [['slab' => '100+', 'price' => '0', 'savings' => 'Bulk']],
        ]);
        $related->save();
        $related->images()->create(['path' => 'products/related.jpg']);

        $otherCategory = Category::create(['name' => 'Gifts', 'is_active' => true]);
        $otherCategoryChild = Category::create(['name' => 'Mugs', 'parent_id' => $otherCategory->id, 'is_active' => true]);
        $product->replicate()->fill([
            'category_id' => $otherCategory->id, 'subcategory_id' => $otherCategoryChild->id,
            'sku' => 'UNRELATED', 'name' => 'Unrelated gift',
        ])->save();
        $hiddenSubcategory = Category::create(['name' => 'Hidden', 'parent_id' => $product->category_id, 'is_active' => false]);
        $product->replicate()->fill([
            'subcategory_id' => $hiddenSubcategory->id, 'sku' => 'HIDDEN', 'name' => 'Hidden accessory',
        ])->save();
        $deleted = $product->replicate()->fill(['sku' => 'DELETED', 'name' => 'Deleted accessory']);
        $deleted->save();
        $deleted->delete();

        $response = $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertSee('w-full px-4 py-8 sm:px-6 sm:py-12', false)
            ->assertSeeInOrder(['Related Products', 'Same subcategory product', 'Explore Other Products', 'Related accessory'])
            ->assertSee('Explore Other Products')
            ->assertSee('Related accessory')
            ->assertSee('SKU: RELATED', false)
            ->assertDontSee('Related product details should not appear in the card.')
            ->assertSee('grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6', false)
            ->assertSee(route('customer.products.show', $related->id))
            ->assertSee('src="/storage/products/related.jpg"', false)
            ->assertSee('100+')
            ->assertDontSee(route('customer.products.show', $product->id))
            ->assertDontSee('Unrelated gift')
            ->assertDontSee('Hidden accessory')
            ->assertDontSee('Deleted accessory');

        $this->assertSame(1, substr_count(
            $response->getContent(),
            'href="'.route('customer.products.show', $sameSubcategoryProduct->id).'"'
        ));
    }

    public function test_related_products_only_include_visible_products_from_the_same_subcategory(): void
    {
        $product = $this->product();
        $sameSubcategoryProduct = $product->replicate()->fill([
            'sku' => 'SAME-SUBCATEGORY', 'name' => 'Same subcategory product',
        ]);
        $sameSubcategoryProduct->save();

        $otherSubcategory = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        $product->replicate()->fill([
            'sku' => 'OTHER-SUBCATEGORY', 'name' => 'Other subcategory product', 'subcategory_id' => $otherSubcategory->id,
        ])->save();
        $inactiveSubcategory = Category::create(['name' => 'Inactive', 'parent_id' => $product->category_id, 'is_active' => false]);
        $product->replicate()->fill([
            'sku' => 'INACTIVE-SUBCATEGORY', 'name' => 'Inactive subcategory product', 'subcategory_id' => $inactiveSubcategory->id,
        ])->save();

        $relatedProductIds = app(CatalogService::class)->show($product->id)['subcategoryRelatedProducts']->modelKeys();

        $this->assertSame([$sameSubcategoryProduct->id], $relatedProductIds);
        $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertSeeInOrder(['Related Products', 'Same subcategory product', 'Explore Other Products'])
            ->assertDontSee('Inactive subcategory product');
    }

    public function test_related_products_are_limited_to_four_and_hidden_when_none_exist(): void
    {
        $product = $this->product();

        $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertDontSee('Related Products')
            ->assertDontSee('Explore Other Products');

        $otherSubcategory = Category::create(['name' => 'Accessories', 'parent_id' => $product->category_id, 'is_active' => true]);
        $relatedProducts = collect();
        for ($i = 1; $i <= 5; $i++) {
            $related = $product->replicate()->fill([
                'sku' => "RELATED-$i", 'name' => "Related product $i", 'subcategory_id' => $otherSubcategory->id,
            ]);
            $related->save();
            $relatedProducts->push($related);
        }

        $response = $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertSee('Explore Other Products');
        $visibleProducts = $relatedProducts->filter(
            fn (Product $related): bool => str_contains($response->getContent(), 'href="'.route('customer.products.show', $related->id).'"')
        );
        $this->assertCount(4, $visibleProducts);
    }

    public function test_subcategory_related_products_are_limited_to_four(): void
    {
        $product = $this->product();
        for ($i = 1; $i <= 5; $i++) {
            $product->replicate()->fill(['sku' => "SAME-SUBCATEGORY-$i", 'name' => "Same subcategory product $i"])->save();
        }

        $relatedProducts = app(CatalogService::class)->show($product->id)['subcategoryRelatedProducts'];

        $this->assertCount(4, $relatedProducts);
    }

    public function test_home_shows_up_to_six_visible_products_per_category(): void
    {
        $product = $this->product();
        for ($i = 2; $i <= 8; $i++) {
            $replicatedProduct = $product->replicate()->fill(['sku' => "CARD-$i", 'name' => "Card $i"]);
            $replicatedProduct->save();
            $replicatedProduct->images()->create(['path' => 'products/card.jpg']);
        }

        $otherCategory = Category::create(['name' => 'Gifts', 'is_active' => true]);
        $otherSubcategory = Category::create(['name' => 'Mugs', 'parent_id' => $otherCategory->id, 'is_active' => true]);
        $singleProduct = $product->replicate();
        $singleProduct->fill([
            'category_id' => $otherCategory->id, 'subcategory_id' => $otherSubcategory->id,
            'sku' => 'GIFT-1', 'name' => 'Only gift',
        ])->save();

        $stationery = Category::create(['name' => 'Stationery', 'is_active' => true]);
        $stationerySubcategory = Category::create(['name' => 'Notebooks', 'parent_id' => $stationery->id, 'is_active' => true]);
        for ($i = 1; $i <= 2; $i++) {
            $product->replicate()->fill([
                'category_id' => $stationery->id, 'subcategory_id' => $stationerySubcategory->id,
                'sku' => "BOOK-$i", 'name' => "Notebook $i",
            ])->save();
        }
        $emptyCategory = Category::create(['name' => 'Empty', 'is_active' => true]);

        $hiddenSubcategory = Category::create(['name' => 'Hidden', 'parent_id' => $otherCategory->id, 'is_active' => false]);
        $product->replicate()->fill([
            'category_id' => $otherCategory->id, 'subcategory_id' => $hiddenSubcategory->id,
            'sku' => 'HIDDEN-1', 'name' => 'Hidden product',
        ])->save();
        $inactiveCategory = Category::create(['name' => 'Inactive', 'is_active' => false]);
        $inactiveSubcategory = Category::create(['name' => 'Inactive child', 'parent_id' => $inactiveCategory->id, 'is_active' => true]);
        $product->replicate()->fill([
            'category_id' => $inactiveCategory->id, 'subcategory_id' => $inactiveSubcategory->id,
            'sku' => 'HIDDEN-2', 'name' => 'Inactive product',
        ])->save();

        $products = app(CatalogService::class)->home()['products'];

        $this->assertCount(3, $products);
        $this->assertCount(6, $products->get($product->category_id));
        $this->assertSame([$singleProduct->id], $products->get($otherCategory->id)->pluck('id')->values()->all());
        $this->assertCount(2, $products->get($stationery->id));
        $response = $this->get(route('customer.home'))->assertOk()->assertSee('Only gift')
            ->assertSee('Notebook 1')->assertSee('Notebook 2')
            ->assertSee('SKU: CARD-', false)
            ->assertSee('h-full w-full object-cover', false)
            ->assertDontSee('Printed card')
            ->assertSee('aria-labelledby="featured-category-'.$product->category_id.'"', false)
            ->assertSee('aria-labelledby="featured-category-'.$otherCategory->id.'"', false)
            ->assertSee('aria-labelledby="featured-category-'.$stationery->id.'"', false)
            ->assertDontSee('aria-labelledby="featured-category-'.$emptyCategory->id.'"', false)
            ->assertSee('grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6', false)
            ->assertDontSee('Hidden product')->assertDontSee('Inactive product');
        $cardLinks = Product::where('category_id', $product->category_id)->get()->filter(
            fn (Product $card) => str_contains($response->getContent(), 'href="'.route('customer.products.show', $card->id).'"')
        );
        $this->assertCount(6, $cardLinks);
    }

    public function test_quote_cart_validates_options_and_saves_product_snapshots(): void
    {
        $product = $this->product();
        Mail::fake();
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Invalid')->call('addToQuote')->assertHasErrors(['option'])
            ->set('option', 'Portrait')->call('addToQuote')->assertHasNoErrors();
        Livewire::test(Quote::class)
            ->assertSee('Custom card')->set([
                'name' => 'Test User', 'phone' => '1234567890', 'email' => 'test@example.test',
                'category_id' => (string) $product->category_id, 'quantity' => '100',
                'message' => 'Double sided',
            ])->call('submit')->assertHasErrors(['terms_accepted' => 'accepted']);
        $this->assertDatabaseCount('customer_enquiries', 0);

        Livewire::test(Quote::class)
            ->set([
                'name' => 'Test User', 'phone' => '1234567890', 'email' => 'test@example.test',
                'category_id' => (string) $product->category_id, 'quantity' => '100',
                'message' => 'Double sided', 'acceptedTerms' => true,
            ])->call('submit')->assertHasNoErrors()->assertSee('submission has been saved');
        $enquiry = DB::table('customer_enquiries')->where('type', 'quote')->first();
        $details = json_decode($enquiry->details, true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame(true, $details['terms_accepted']);
        $this->assertSame('Custom card', $details['items'][0]['name']);
        $this->assertSame('CARD-1', $details['items'][0]['sku']);
        $this->assertSame('Portrait', $details['items'][0]['option']);
        $this->assertSame([], session('customer_quote_cart', []));

        Mail::assertSent(CustomerEnquirySubmitted::class, fn (CustomerEnquirySubmitted $mail): bool => $mail->type === 'quote'
            && $mail->forOwner && $mail->hasTo('owner@example.test')
            && str_contains($mail->render(), 'SKU: CARD-1'));
        Mail::assertSent(CustomerEnquirySubmitted::class, fn (CustomerEnquirySubmitted $mail): bool => $mail->type === 'quote'
            && ! $mail->forOwner && $mail->hasTo('test@example.test')
            && str_contains($mail->render(), 'SKU: CARD-1'));
    }

    public function test_quote_form_links_to_terms_and_privacy_policies(): void
    {
        $this->get(route('customer.quote'))
            ->assertOk()
            ->assertSee('id="accepted-terms"', false)
            ->assertSee('I agree to the', false)
            ->assertSee('href="'.route('customer.terms').'"', false)
            ->assertSee('href="'.route('customer.privacy').'"', false)
            ->assertSee(asset('customer/frontend.js'), false);
    }

    public function test_quote_allows_other_category_without_email_and_skips_customer_confirmation(): void
    {
        Mail::fake();
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(Quote::class)
            ->assertSee('<option value="other">Others</option>', false)
            ->assertDontSee('Email address *')
            ->set([
                'name' => 'Test User',
                'phone' => '1234567890',
                'email' => 'not-an-email',
                'category_id' => 'other',
                'quantity' => '10',
                'acceptedTerms' => true,
            ])
            ->call('submit')
            ->assertHasErrors(['email'])
            ->assertHasNoErrors('category_id')
            ->set('email', '')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('submission has been saved');

        $enquiry = DB::table('customer_enquiries')->where('type', 'quote')->firstOrFail();
        $details = json_decode($enquiry->details, true, flags: JSON_THROW_ON_ERROR);

        $this->assertNull($enquiry->email);
        $this->assertSame('Others', $details['category_name']);
        Mail::assertSentTimes(CustomerEnquirySubmitted::class, 1);
        Mail::assertSent(CustomerEnquirySubmitted::class, fn (CustomerEnquirySubmitted $mail): bool => $mail->forOwner
            && $mail->hasTo('owner@example.test'));
    }

    public function test_product_requires_an_option_and_a_value_for_each_variant_label(): void
    {
        $product = $this->product();
        $product->update(['variants' => [
            ['label' => 'Color', 'value' => 'Red', 'image' => 'products/red.png'],
            ['label' => 'Color', 'value' => 'Blue'],
            ['label' => 'Size', 'value' => 'Large'],
        ]]);

        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->assertDontSee('No preference')
            ->call('addToQuote')
            ->assertHasErrors(['option', 'selectedVariants.'.bin2hex('Color'), 'selectedVariants.'.bin2hex('Size')])
            ->assertSee('Choose a value for Color.')
            ->assertSee('Choose a value for Size.')
            ->set('option', 'Portrait')
            ->call('addToQuote')
            ->assertHasErrors(['selectedVariants.'.bin2hex('Color'), 'selectedVariants.'.bin2hex('Size')])
            ->set('selectedVariants.'.bin2hex('Color'), 'Red')
            ->call('addToQuote')
            ->assertHasErrors(['selectedVariants.'.bin2hex('Size')])
            ->set('option', '')
            ->set('selectedVariants.'.bin2hex('Size'), 'Large')
            ->call('addToQuote')
            ->assertHasErrors(['option'])
            ->set('option', 'Portrait')
            ->call('addToQuote')
            ->assertHasNoErrors()
            ->set('selectedVariants.'.bin2hex('Color'), '')
            ->call('addToQuote')
            ->assertHasErrors(['selectedVariants.'.bin2hex('Color')])
            ->assertDontSee('Product added to your quote list.');
        $this->assertSame([
            ['label' => 'Color', 'value' => 'Red'],
            ['label' => 'Size', 'value' => 'Large'],
        ], session('customer_quote_cart')[$product->id]['variants']);
    }

    public function test_selected_variants_are_included_in_the_quote_and_enquiry(): void
    {
        $product = $this->product();
        $product->update(['variants' => [
            ['label' => 'Color', 'value' => 'Red'],
            ['label' => 'Color', 'value' => 'Blue'],
            ['label' => 'Size', 'value' => 'Large'],
        ]]);
        Mail::fake();
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Portrait')
            ->set('selectedVariants.'.bin2hex('Color'), 'Blue')
            ->set('selectedVariants.'.bin2hex('Size'), 'Large')
            ->call('addToQuote')->assertHasNoErrors();

        Livewire::test(Quote::class)
            ->assertSee('Color: Blue')->assertSee('Size: Large')
            ->set([
                'name' => 'Test User', 'phone' => '1234567890', 'email' => 'test@example.test',
                'category_id' => (string) $product->category_id, 'quantity' => '100',
                'acceptedTerms' => true,
            ])->call('submit')->assertHasNoErrors();

        $enquiry = DB::table('customer_enquiries')->where('type', 'quote')->first();
        $details = json_decode($enquiry->details, true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame([
            ['label' => 'Color', 'value' => 'Blue'],
            ['label' => 'Size', 'value' => 'Large'],
        ], $details['items'][0]['variants']);
        Mail::assertSent(CustomerEnquirySubmitted::class, function (CustomerEnquirySubmitted $mail): bool {
            $rendered = $mail->render();

            return str_contains($rendered, 'Color: Blue') && str_contains($rendered, 'Size: Large');
        });

        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');
        Livewire::test(QuoteInquiries::class)->call('viewInquiry', $enquiry->id)
            ->assertSee('Color: Blue')->assertSee('Size: Large');
    }

    public function test_invalid_or_removed_selected_variants_cannot_be_quoted(): void
    {
        $product = $this->product();
        $product->update(['variants' => [
            ['label' => 'Color', 'value' => 'Red'],
            ['label' => 'Size', 'value' => 'Large'],
        ]]);

        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Portrait')
            ->set('selectedVariants.'.bin2hex('Color'), 'Large')
            ->set('selectedVariants.'.bin2hex('Size'), 'Large')
            ->call('addToQuote')->assertHasErrors(['selectedVariants']);
        $this->assertSame([], session('customer_quote_cart', []));

        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Portrait')
            ->set('selectedVariants.'.bin2hex('Color'), 'Red')
            ->set('selectedVariants.'.bin2hex('Size'), 'Large')
            ->call('addToQuote')->assertHasNoErrors();
        $product->update(['variants' => [['label' => 'Color', 'value' => 'Blue']]]);
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(Quote::class)->assertSee('unavailable')
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test', 'category_id' => (string) $product->category_id, 'quantity' => '1', 'acceptedTerms' => true])
            ->call('submit')->assertHasErrors(['cart']);
        $this->assertDatabaseCount('customer_enquiries', 0);
    }

    public function test_existing_quote_item_is_unavailable_if_a_required_variant_is_missing(): void
    {
        $product = $this->product();
        $product->update(['variants' => [
            ['label' => 'Color', 'value' => 'Red'],
            ['label' => 'Size', 'value' => 'Large'],
        ]]);
        session(['customer_quote_cart' => [
            $product->id => ['id' => $product->id, 'option' => 'Portrait', 'variants' => [
                ['label' => 'Color', 'value' => 'Red'],
            ]],
        ]]);
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(Quote::class)->assertSee('unavailable')
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test', 'category_id' => (string) $product->category_id, 'quantity' => '1', 'acceptedTerms' => true])
            ->call('submit')->assertHasErrors(['cart']);
        $this->assertDatabaseCount('customer_enquiries', 0);
    }

    public function test_unavailable_quote_items_cannot_be_submitted_and_can_be_removed(): void
    {
        $product = $this->product();
        Mail::fake();
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Portrait')->call('addToQuote');
        $product->delete();
        Livewire::test(Quote::class)
            ->assertSee('unavailable')
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test', 'category_id' => (string) $product->category_id, 'quantity' => '1', 'acceptedTerms' => true])
            ->call('submit')->assertHasErrors(['cart'])
            ->call('removeItem', $product->id)->call('submit')->assertHasNoErrors();
        $this->assertDatabaseCount('customer_enquiries', 1);
    }

    public function test_contact_and_career_submissions_are_validated_and_files_remain_private(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();
        config()->set('mail.owner_address', 'owner@example.test');

        Livewire::test(Contact::class)->call('submit')->assertHasErrors(['name', 'phone', 'email', 'message', 'terms_accepted'])
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test', 'message' => 'Hello'])
            ->call('submit')->assertHasErrors(['terms_accepted' => 'accepted'])
            ->set('acceptedTerms', true)
            ->call('submit')->assertHasNoErrors();
        $contactEnquiry = DB::table('customer_enquiries')->where('type', 'contact')->firstOrFail();
        $this->assertSame(
            true,
            json_decode($contactEnquiry->details, true, flags: JSON_THROW_ON_ERROR)['terms_accepted'],
        );
        $this->get(route('customer.contact'))
            ->assertSee('I agree to the', false)
            ->assertSee(route('customer.terms'), false)
            ->assertSee(route('customer.privacy'), false);
        $this->get(route('customer.terms'))->assertOk()->assertSee('Terms &amp; Conditions', false);
        $this->get(route('customer.privacy'))->assertOk()->assertSee('Privacy Policy');
        CareerOpening::factory()->create(['title' => 'Senior Graphic Designer']);
        Livewire::test(Career::class)
            ->call('apply', 'Senior Graphic Designer')
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test'])
            ->set('attachment', UploadedFile::fake()->create('resume.pdf', 20, 'application/pdf'))
            ->call('submit')->assertHasNoErrors();
        $this->assertDatabaseCount('customer_enquiries', 2);
        $enquiry = DB::table('customer_enquiries')->where('type', 'career')->first();
        Storage::disk('local')->assertExists($enquiry->attachment_path);
        Storage::disk('public')->assertMissing($enquiry->attachment_path);

        Mail::assertSent(CustomerEnquirySubmitted::class, 2);
    }

    public function test_enquiry_emails_render_contact_and_quote_details_safely(): void
    {
        $contactEmail = new CustomerEnquirySubmitted('contact', [
            'name' => 'Test Customer',
            'email' => 'test@example.test',
            'phone' => '1234567890',
            'message' => '<script>alert(1)</script>',
        ], false);
        $quoteEmail = new CustomerEnquirySubmitted('quote', [
            'name' => 'Quote Customer',
            'email' => 'quote@example.test',
            'phone' => '1234567890',
            'company' => 'Example Company',
            'category_name' => 'Cards',
            'quantity' => 100,
            'message' => 'Double sided',
            'items' => [['name' => 'Custom card', 'option' => 'Portrait']],
        ], true);
        $customerQuoteEmail = new CustomerEnquirySubmitted('quote', [
            'name' => 'Quote Customer',
            'email' => 'quote@example.test',
            'phone' => '1234567890',
            'company' => 'Example Company',
            'category_name' => 'Cards',
            'quantity' => 100,
            'message' => 'Double sided',
            'items' => [['name' => 'Custom card', 'option' => 'Portrait']],
        ], false);
        $ownerContactEmail = new CustomerEnquirySubmitted('contact', [
            'name' => 'Test Customer',
            'email' => 'test@example.test',
            'phone' => '1234567890',
            'message' => '<script>alert(1)</script>',
        ], true);

        $this->assertTrue(str_starts_with($contactEmail->envelope()->subject, 'We received your contact enquiry at '));
        $contactHtml = $contactEmail->render();
        $this->assertTrue(str_contains($contactHtml, 'src="data:image/'));
        $appUrlPosition = strpos($contactHtml, 'href="'.config('app.url').'"');
        $logoPosition = strpos($contactHtml, 'src="data:image/');
        $this->assertTrue($appUrlPosition !== false && $logoPosition !== false && $appUrlPosition < $logoPosition);
        $this->assertFalse(str_contains($contactHtml, 'Test Customer'));
        $this->assertFalse(str_contains($contactHtml, 'test@example.test'));
        $this->assertFalse(str_contains($contactHtml, '1234567890'));
        $this->assertFalse(str_contains($contactHtml, 'alert(1)'));
        $this->assertFalse(str_contains($contactHtml, 'MAA PITAMBARA CARDS'));
        $this->assertFalse(str_contains($contactHtml, '<script>alert(1)</script>'));

        $ownerContactHtml = $ownerContactEmail->render();
        $this->assertTrue(str_contains($ownerContactHtml, 'Test Customer'));
        $this->assertTrue(str_contains($ownerContactHtml, 'test@example.test'));
        $this->assertTrue(str_contains($ownerContactHtml, '1234567890'));
        $this->assertTrue(str_contains($ownerContactHtml, 'alert(1)'));
        $this->assertFalse(str_contains($ownerContactHtml, '<script>alert(1)</script>'));

        $this->assertTrue(str_starts_with($quoteEmail->envelope()->subject, 'New quote request at '));
        $quoteEmail->assertSeeInHtml('Example Company');
        $quoteEmail->assertSeeInHtml('Custom card');

        $customerQuoteHtml = $customerQuoteEmail->render();
        $this->assertFalse(str_contains($customerQuoteHtml, 'Quote Customer'));
        $this->assertFalse(str_contains($customerQuoteHtml, 'quote@example.test'));
        $this->assertFalse(str_contains($customerQuoteHtml, '1234567890'));
        $this->assertFalse(str_contains($customerQuoteHtml, 'Example Company'));
        $this->assertFalse(str_contains($customerQuoteHtml, 'Double sided'));
        $this->assertTrue(str_contains($customerQuoteHtml, 'Cards'));
        $this->assertTrue(str_contains($customerQuoteHtml, 'Custom card'));
    }
}
