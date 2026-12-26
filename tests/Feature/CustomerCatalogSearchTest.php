<?php

namespace Tests\Feature;

use App\Livewire\Customer\Navigation;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerCatalogSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_search_matches_product_name_sku_category_and_subcategory(): void
    {
        $cards = Category::create(['name' => 'Cards', 'is_active' => true]);
        $identity = Category::create(['name' => 'Identity', 'parent_id' => $cards->id, 'is_active' => true]);
        Product::create([
            'category_id' => $cards->id,
            'subcategory_id' => $identity->id,
            'sku' => 'CARD-1',
            'name' => 'Custom card',
            'description' => 'Printed card',
            'specifications' => [],
            'options' => ['Portrait'],
            'pricing_tiers' => [],
        ]);

        $gifts = Category::create(['name' => 'Gifts', 'is_active' => true]);
        $mugs = Category::create(['name' => 'Mugs', 'parent_id' => $gifts->id, 'is_active' => true]);
        Product::create([
            'category_id' => $gifts->id,
            'subcategory_id' => $mugs->id,
            'sku' => 'MUG-2',
            'name' => 'Ceramic mug',
            'description' => 'Printed mug',
            'specifications' => [],
            'options' => ['White'],
            'pricing_tiers' => [],
        ]);

        foreach ([
            'Custom card' => ['Custom card', 'Ceramic mug'],
            'CARD-1' => ['Custom card', 'Ceramic mug'],
            'Cards' => ['Custom card', 'Ceramic mug'],
            'Mugs' => ['Ceramic mug', 'Custom card'],
        ] as $search => [$expectedProduct, $excludedProduct]) {
            $this->get(route('customer.catalog', ['search' => $search]))
                ->assertOk()
                ->assertSee($expectedProduct)
                ->assertDontSee($excludedProduct);
        }

        $this->get(route('customer.catalog', ['search' => 'no matching product']))
            ->assertOk()
            ->assertSee('No products match your search.');
    }

    public function test_header_search_dialog_submits_queries_to_catalog_without_suggestions(): void
    {
        $this->get(route('customer.home'))
            ->assertOk()
            ->assertSee('Search products')
            ->assertSee('method="get"', false)
            ->assertSee('action="'.route('customer.catalog').'"', false)
            ->assertSee('name="search"', false)
            ->assertSee('wire:model="search"', false)
            ->assertSee('wire:submit="performSearch"', false)
            ->assertSee('wire:loading.attr="disabled"', false)
            ->assertSee('Searching...', false)
            ->assertSee('Search by product name, SKU, category or subcategory.')
            ->assertDontSee('wire:model.live', false)
            ->assertDontSee('View all results');
    }

    public function test_header_search_uses_livewire_navigation_to_catalog_results(): void
    {
        Livewire::test(Navigation::class)
            ->set('search', 'register')
            ->call('performSearch')
            ->assertRedirect(route('customer.catalog', ['search' => 'register']));
    }

    public function test_catalog_search_binds_query_input_and_escapes_it_in_results(): void
    {
        $cards = Category::create(['name' => 'Cards', 'is_active' => true]);
        $identity = Category::create(['name' => 'Identity', 'parent_id' => $cards->id, 'is_active' => true]);
        Product::create([
            'category_id' => $cards->id,
            'subcategory_id' => $identity->id,
            'sku' => 'CARD-1',
            'name' => 'Custom card',
            'description' => 'Printed card',
            'specifications' => [],
            'options' => ['Portrait'],
            'pricing_tiers' => [],
        ]);

        $this->get(route('customer.catalog', ['search' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('Custom card')
            ->assertSee('No products match your search.');

        $script = '<script>alert("xss")</script>';
        $this->get(route('customer.catalog', ['search' => $script]))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee($script, false);
    }
}
