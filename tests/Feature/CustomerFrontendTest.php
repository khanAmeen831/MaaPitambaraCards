<?php

namespace Tests\Feature;

use App\Livewire\Customer\Career;
use App\Livewire\Customer\Contact;
use App\Livewire\Customer\ProductDetails;
use App\Livewire\Customer\Quote;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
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
        $this->get(route('customer.categories.show', $product->category_id))->assertOk()->assertSee('Custom card');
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

    public function test_quote_cart_validates_options_and_saves_product_snapshots(): void
    {
        $product = $this->product();
        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Invalid')->call('addToQuote')->assertHasErrors(['option'])
            ->set('option', 'Portrait')->call('addToQuote')->assertHasNoErrors();
        Livewire::test(Quote::class)
            ->assertSee('Custom card')->set([
                'name' => 'Test User', 'phone' => '1234567890', 'email' => 'test@example.test',
                'category_id' => (string) $product->category_id, 'quantity' => '100',
                'message' => 'Double sided',
            ])->call('submit')->assertHasNoErrors()->assertSee('submission has been saved');
        $enquiry = DB::table('customer_enquiries')->where('type', 'quote')->first();
        $details = json_decode($enquiry->details, true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Custom card', $details['items'][0]['name']);
        $this->assertSame('Portrait', $details['items'][0]['option']);
        $this->assertSame([], session('customer_quote_cart', []));
    }

    public function test_unavailable_quote_items_cannot_be_submitted_and_can_be_removed(): void
    {
        $product = $this->product();
        Livewire::test(ProductDetails::class, ['productId' => $product->id])
            ->set('option', 'Portrait')->call('addToQuote');
        $product->delete();
        Livewire::test(Quote::class)
            ->assertSee('unavailable')
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test', 'category_id' => (string) $product->category_id, 'quantity' => '1'])
            ->call('submit')->assertHasErrors(['cart'])
            ->call('removeItem', $product->id)->call('submit')->assertHasNoErrors();
        $this->assertDatabaseCount('customer_enquiries', 1);
    }

    public function test_contact_and_career_submissions_are_validated_and_files_remain_private(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Livewire::test(Contact::class)->call('submit')->assertHasErrors(['name', 'phone', 'email', 'message'])
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test', 'message' => 'Hello'])
            ->call('submit')->assertHasNoErrors();
        Livewire::test(Career::class)
            ->call('apply', 'Senior Graphic Designer')
            ->set(['name' => 'Test', 'phone' => '123', 'email' => 'test@example.test'])
            ->set('attachment', UploadedFile::fake()->create('resume.pdf', 20, 'application/pdf'))
            ->call('submit')->assertHasNoErrors();
        $this->assertDatabaseCount('customer_enquiries', 2);
        $enquiry = DB::table('customer_enquiries')->where('type', 'career')->first();
        Storage::disk('local')->assertExists($enquiry->attachment_path);
        Storage::disk('public')->assertMissing($enquiry->attachment_path);
    }
}
