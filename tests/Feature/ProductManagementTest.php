<?php

namespace Tests\Feature;

use App\Livewire\Admin\ProductForm;
use App\Livewire\Admin\Products;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Category $subcategory;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->category = Category::create(['name' => 'Cards', 'is_active' => true]);
        $this->subcategory = Category::create(['name' => 'ID cards', 'parent_id' => $this->category->id, 'is_active' => true]);
    }

    private function image(string $name = 'product.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=',
            true,
        ));
    }

    private function fields(): array
    {
        return [
            'category_id' => (string) $this->category->id,
            'subcategory_id' => (string) $this->subcategory->id,
            'sku' => 'ID-101',
            'name' => 'PVC ID cards',
            'description' => 'Custom printed ID cards.',
            'specifications' => [
                ['label' => 'Material', 'value' => 'PVC'],
                ['label' => 'Finish', 'value' => 'Glossy'],
            ],
            'options' => ['Portrait', 'Landscape'],
            'pricing_tiers' => [
                ['slab' => '25 - 99 pcs', 'price' => '45', 'savings' => 'Standard'],
                ['slab' => '1000+ pcs', 'price' => 'Custom Quote', 'savings' => 'Wholesale'],
            ],
        ];
    }

    public function test_admin_can_create_view_edit_and_soft_delete_product_with_multiple_images(): void
    {
        $fields = $this->fields();
        unset($fields['sku']);

        Livewire::test(ProductForm::class)
            ->assertSet('sku', 'MPC-ID-0001')
            ->set($fields)
            ->set('images', [$this->image(), $this->image('second.png')])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));
        $this->get(route('admin.products'))->assertSee('Product created.');

        $product = Product::with('images')->firstOrFail();
        $this->assertSame('MPC-ID-0001', $product->sku);
        $this->assertEquals($this->category->id, $product->category_id);
        $this->assertEquals($this->subcategory->id, $product->subcategory_id);
        $this->assertSame($this->fields()['specifications'], $product->specifications);
        $this->assertSame($this->fields()['options'], $product->options);
        $this->assertSame($this->fields()['pricing_tiers'], $product->pricing_tiers);
        $this->assertCount(2, $product->images);
        $oldPath = $product->images[0]->path;
        $keptPath = $product->images[1]->path;
        Storage::disk('public')->assertExists([$oldPath, $keptPath]);
        $this->get(route('admin.products.show', $product->id))
            ->assertOk()->assertSee('PVC ID cards')->assertSee('Material')->assertSee('Portrait')
            ->assertSee('Custom Quote')->assertSee('Wholesale');

        Livewire::test(ProductForm::class, ['productId' => $product->id])
            ->assertSet('sku', 'MPC-ID-0001')
            ->call('removeImage', $product->images[0]->id)
            ->set('sku', 'CUSTOM-EDIT-01')
            ->set('name', 'Updated cards')
            ->set('images', [$this->image('replacement.png')])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));
        $this->get(route('admin.products'))->assertSee('Product updated.');
        $product->refresh()->load('images');
        $this->assertSame('Updated cards', $product->name);
        $this->assertSame('CUSTOM-EDIT-01', $product->sku);
        $this->assertCount(2, $product->images);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists([$keptPath, $product->images[1]->path]);

        Livewire::test(Products::class)->call('deleteProduct', $product->id)->assertSee('Product deleted.');
        $this->assertSoftDeleted('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing([$keptPath, $product->images[1]->path]);
        $this->get(route('admin.products.show', $product->id))->assertNotFound();
    }

    public function test_listing_create_and_edit_have_separate_pages(): void
    {
        Livewire::test(ProductForm::class)->set($this->fields())
            ->set('images', [$this->image()])->call('save')->assertHasNoErrors();
        $product = Product::firstOrFail();

        $this->get(route('admin.products'))
            ->assertOk()->assertSee('PVC ID cards')
            ->assertSee(route('admin.products.create'))
            ->assertSee(route('admin.products.edit', $product->id))
            ->assertDontSee('product-name');
        $this->get(route('admin.products.create'))
            ->assertOk()->assertSee('product-name')->assertDontSee('All products');
        $this->get(route('admin.products.edit', $product->id))
            ->assertOk()->assertSee('PVC ID cards')->assertSee('product-name')->assertDontSee('All products');
        $this->get(route('admin.products.edit', 99999))->assertNotFound();
    }

    public function test_admin_can_add_edit_and_remove_optional_variants(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red & blue')
            ->set('variantImages.1', $this->image('red.png'))
            ->call('addVariant')
            ->set('variants.2.label', 'Size')
            ->set('variants.2.value', 'Large')
            ->set('variantImages.2', $this->image('large.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::firstOrFail();
        $colorImagePath = $product->variants[0]['image'];
        $sizeImagePath = $product->variants[1]['image'];
        $this->assertSame([
            ['label' => 'Color', 'value' => 'Red & blue', 'image' => $colorImagePath],
            ['label' => 'Size', 'value' => 'Large', 'image' => $sizeImagePath],
        ], $product->variants);
        Storage::disk('public')->assertExists([$colorImagePath, $sizeImagePath]);
        $this->get(route('customer.products.show', $product->id))
            ->assertOk()->assertSee('Variants')->assertSee('Color')->assertSee('Red & blue')->assertSee('Size')->assertSee('Large')
            ->assertSee('data-variant-image="/storage/'.$colorImagePath.'"', false);
        $this->get(route('admin.products.show', $product->id))
            ->assertOk()->assertSee('Variants')->assertSee('Color')->assertSee('Red & blue');

        Livewire::test(ProductForm::class, ['productId' => $product->id])
            ->assertSet('variants', $product->variants)
            ->call('removeVariant', 0)
            ->call('addVariant')
            ->set('variants.3.label', 'Finish')
            ->set('variants.3.value', 'Matte')
            ->set('variantImages.1', $this->image('large-replacement.png'))
            ->set('variantImages.3', $this->image('matte.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh();
        $replacementSizeImagePath = $product->variants[0]['image'];
        $finishImagePath = $product->variants[1]['image'];
        $this->assertSame([
            ['label' => 'Size', 'value' => 'Large', 'image' => $replacementSizeImagePath],
            ['label' => 'Finish', 'value' => 'Matte', 'image' => $finishImagePath],
        ], $product->variants);
        Storage::disk('public')->assertMissing($colorImagePath);
        Storage::disk('public')->assertMissing($sizeImagePath);
        Storage::disk('public')->assertExists([$replacementSizeImagePath, $finishImagePath]);

        Livewire::test(ProductForm::class, ['productId' => $product->id])
            ->call('removeVariant', 0)
            ->call('removeVariant', 1)
            ->call('save')
            ->assertHasNoErrors();
        $this->assertSame([], $product->refresh()->variants);
        Storage::disk('public')->assertMissing($replacementSizeImagePath);
        Storage::disk('public')->assertMissing($finishImagePath);
        $this->get(route('customer.products.show', $product->id))
            ->assertOk()->assertDontSee('product-variants-heading', false);
    }

    public function test_new_variant_requires_a_valid_image(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red')
            ->call('save')
            ->assertHasErrors('variantImages.1');

        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red')
            ->set('variantImages.1', UploadedFile::fake()->create('bad.txt', 1, 'text/plain'))
            ->call('save')
            ->assertHasErrors('variantImages.1');

        $this->assertSame([], Storage::disk('public')->allFiles('products'));

        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red')
            ->set('variantImages.1', $this->image('red.png'))
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNotEmpty(Product::firstOrFail()->variants[0]['image']);
    }

    public function test_editing_one_variant_image_only_deletes_its_previous_file(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red')
            ->set('variantImages.1', $this->image('red.png'))
            ->call('addVariant')
            ->set('variants.2.label', 'Size')
            ->set('variants.2.value', 'Large')
            ->set('variantImages.2', $this->image('large.png'))
            ->call('addVariant')
            ->set('variants.3.label', 'Finish')
            ->set('variants.3.value', 'Matte')
            ->set('variantImages.3', $this->image('matte.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::with('images')->firstOrFail();
        $oldVariantImagePaths = array_column($product->variants, 'image');
        $galleryImagePath = $product->images[0]->path;

        Livewire::test(ProductForm::class, ['productId' => $product->id])
            ->set('variantImages.0', $this->image('red-replacement.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh();
        $replacementImagePath = $product->variants[0]['image'];
        $this->assertNotSame($oldVariantImagePaths[0], $replacementImagePath);
        Storage::disk('public')->assertMissing($oldVariantImagePaths[0]);
        Storage::disk('public')->assertExists([
            $replacementImagePath,
            $oldVariantImagePaths[1],
            $oldVariantImagePaths[2],
            $galleryImagePath,
        ]);
    }

    public function test_new_product_can_use_a_variant_image_without_a_product_gallery_image(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red')
            ->set('variantImages.1', $this->image('red.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::with('images')->firstOrFail();
        $variantImagePath = $product->variants[0]['image'];
        $this->assertCount(0, $product->images);
        Storage::disk('public')->assertExists($variantImagePath);
        $this->get(route('admin.products'))
            ->assertOk()
            ->assertSee('src="'.asset('storage/'.$variantImagePath).'"', false);
        $this->get(route('customer.products.show', $product->id))
            ->assertOk()
            ->assertSee('src="/storage/'.$variantImagePath.'"', false);
        $this->get(route('customer.categories.show', $product->category_id))
            ->assertOk()
            ->assertSee('src="/storage/'.$variantImagePath.'"', false);

        Livewire::test(ProductForm::class, ['productId' => $product->id])
            ->set('name', 'Updated variant-only product')
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh()->load('images');
        $this->assertCount(0, $product->images);
        $this->assertSame($variantImagePath, $product->variants[0]['image']);
    }

    public function test_deleting_a_product_removes_its_product_and_variant_images(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->set('variants.1.label', 'Color')
            ->set('variants.1.value', 'Red')
            ->set('variantImages.1', $this->image('red.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::with('images')->firstOrFail();
        $imagePaths = [
            $product->images[0]->path,
            $product->variants[0]['image'],
        ];
        Storage::disk('public')->assertExists($imagePaths);

        Livewire::test(Products::class)
            ->call('deleteProduct', $product->id)
            ->assertSee('Product deleted.');

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePaths);
    }

    public function test_variant_image_can_replace_the_last_product_gallery_image_on_edit(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('save')
            ->assertHasNoErrors();
        $product = Product::with('images')->firstOrFail();
        $galleryImagePath = $product->images[0]->path;

        Livewire::test(ProductForm::class, ['productId' => $product->id])
            ->call('removeImage', $product->images[0]->id)
            ->call('addVariant')
            ->set('variants.3.label', 'Color')
            ->set('variants.3.value', 'Red')
            ->set('variantImages.3', $this->image('red.png'))
            ->call('save')
            ->assertHasNoErrors();

        $product->refresh()->load('images');
        $variantImagePath = $product->variants[0]['image'];
        $this->assertCount(0, $product->images);
        Storage::disk('public')->assertMissing($galleryImagePath);
        Storage::disk('public')->assertExists($variantImagePath);
    }

    public function test_added_variant_requires_both_label_and_value(): void
    {
        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('images', [$this->image()])
            ->call('addVariant')
            ->call('save')
            ->assertHasErrors(['variants.1.label', 'variants.1.value'])
            ->set('variants.1.label', 'Color')
            ->call('save')
            ->assertHasErrors(['variants.1.value']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_search_filters_by_sku_and_categories_and_resets_pagination(): void
    {
        for ($index = 1; $index <= 11; $index++) {
            $sku = sprintf('SKU-%02d', $index);
            $product = Product::create(array_merge($this->fields(), [
                'sku' => $sku,
                'name' => sprintf('Product %02d', $index),
            ]));
            $product->images()->create(['path' => 'products/'.$sku.'.png']);
        }

        Livewire::test(Products::class)
            ->call('nextPage')
            ->assertSee('Product 01')
            ->set('search', 'SKU-01')
            ->assertSee('Product 01')
            ->assertDontSee('Product 11')
            ->set('search', 'Product 05')
            ->assertSee('Product 05')
            ->assertDontSee('Product 11')
            ->set('search', 'id cards')
            ->assertSee('Product 11')
            ->assertSee('Product 02')
            ->assertDontSee('Product 01')
            ->set('search', 'Cards')
            ->assertSee('Product 11')
            ->assertSee('Product 02')
            ->assertDontSee('Product 01')
            ->set('search', 'no matching product')
            ->assertSee('No products match your search.');
    }

    public function test_required_fields_and_image_validation(): void
    {
        Livewire::test(ProductForm::class)
            ->set('specifications', [])->set('options', [])->set('pricing_tiers', [])
            ->call('save')
            ->assertHasErrors(['category_id', 'subcategory_id', 'name', 'description', 'specifications', 'options', 'pricing_tiers']);

        Livewire::test(ProductForm::class)->set($this->fields())->call('save')->assertHasErrors(['images']);
        Livewire::test(ProductForm::class)->set($this->fields())
            ->set('images', [UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>')])
            ->call('save')->assertHasErrors(['images.0']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_only_active_matching_categories_can_be_selected(): void
    {
        $other = Category::create(['name' => 'Other', 'is_active' => true]);
        $otherChild = Category::create(['name' => 'Other child', 'parent_id' => $other->id, 'is_active' => true]);
        $inactive = Category::create(['name' => 'Inactive child', 'parent_id' => $this->category->id, 'is_active' => false]);
        $deleted = Category::create(['name' => 'Deleted child', 'parent_id' => $this->category->id, 'is_active' => true]);
        $deleted->delete();

        Livewire::test(ProductForm::class)
            ->set('category_id', (string) $this->category->id)
            ->assertSee('ID cards')->assertDontSee('Other child')->assertDontSee('Inactive child')->assertDontSee('Deleted child')
            ->set('subcategory_id', (string) $this->subcategory->id)
            ->set('category_id', (string) $other->id)
            ->assertSet('subcategory_id', '')->assertSee('Other child')->assertDontSee('ID cards');

        foreach ([$otherChild->id, $inactive->id, $deleted->id, 99999] as $invalidId) {
            Livewire::test(ProductForm::class)->set($this->fields())
                ->set('subcategory_id', (string) $invalidId)
                ->set('images', [$this->image()])->call('save')->assertHasErrors(['subcategory_id']);
        }
        $this->category->update(['is_active' => false]);
        Livewire::test(ProductForm::class)->set($this->fields())
            ->set('images', [$this->image()])->call('save')->assertHasErrors(['category_id']);
        $this->assertSame([], Storage::disk('public')->allFiles('products'));
    }

    public function test_new_product_sku_can_be_reused_after_soft_deletion(): void
    {
        $deletedProduct = Product::create(array_merge($this->fields(), [
            'sku' => 'MPC-ID-0001',
            'name' => 'Deleted product',
        ]));
        $deletedProduct->delete();
        Product::create(array_merge($this->fields(), [
            'sku' => 'MPC-ID-0002',
            'name' => 'Active product',
        ]));

        Livewire::test(ProductForm::class)
            ->assertSet('sku', 'MPC-ID-0001')
            ->assertDontSee('readonly', false)
            ->set($this->fields())
            ->set('sku', 'MPC-ID-0001')
            ->set('name', 'Replacement product')
            ->set('images', [$this->image()])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.products'));

        $this->assertSoftDeleted('products', ['id' => $deletedProduct->id]);
        $this->assertDatabaseHas('products', ['id' => $deletedProduct->id, 'sku' => 'MPC-ID-0001']);
        $this->assertDatabaseHas('products', ['name' => 'Replacement product', 'sku' => 'MPC-ID-0001', 'deleted_at' => null]);
    }

    public function test_admin_can_set_a_manual_sku_but_cannot_duplicate_an_active_sku(): void
    {
        Livewire::test(ProductForm::class)
            ->assertDontSee('readonly', false)
            ->set($this->fields())
            ->set('sku', 'MANUAL-001')
            ->set('images', [$this->image()])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('products', ['name' => 'PVC ID cards', 'sku' => 'MANUAL-001', 'deleted_at' => null]);

        Livewire::test(ProductForm::class)
            ->set($this->fields())
            ->set('sku', 'MANUAL-001')
            ->set('images', [$this->image('duplicate.png')])
            ->call('save')
            ->assertHasErrors(['sku'])
            ->assertSee('This SKU has already been taken.');

        $this->assertDatabaseCount('products', 1);
    }

    public function test_at_least_one_existing_image_must_remain_and_other_products_images_cannot_be_removed(): void
    {
        Livewire::test(ProductForm::class)->set($this->fields())->set('images', [$this->image()])->call('save')->assertHasNoErrors();
        $first = Product::with('images')->firstOrFail();
        $secondFields = array_merge($this->fields(), ['sku' => 'ID-102', 'name' => 'Other product']);
        Livewire::test(ProductForm::class)->set($secondFields)->set('images', [$this->image()])->call('save')->assertHasNoErrors();
        $second = Product::with('images')->where('name', 'Other product')->firstOrFail();

        Livewire::test(ProductForm::class, ['productId' => $first->id])
            ->call('removeImage', $first->images[0]->id)->call('save')->assertHasErrors(['images']);
        Storage::disk('public')->assertExists($first->images[0]->path);

        Livewire::test(ProductForm::class, ['productId' => $first->id])
            ->set('removed_image_ids', [$second->images[0]->id])
            ->set('images', [$this->image('new.png')])
            ->call('save')->assertHasErrors(['images']);
        Storage::disk('public')->assertExists([$first->images[0]->path, $second->images[0]->path]);
        $this->assertCount(2, Storage::disk('public')->allFiles('products'));
    }

    public function test_products_are_admin_only(): void
    {
        Auth::guard('admin')->logout();
        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.products'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.create'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.edit', 1))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.show', 1))->assertRedirect(route('admin.login'));
        $this->expectException(AuthenticationException::class);
        app(ProductService::class)->delete(1);
    }
}
