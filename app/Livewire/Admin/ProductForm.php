<?php

namespace App\Livewire\Admin;

use App\Services\ProductService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class ProductForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public array $existingImages = [];

    #[Locked]
    public string $currentCategoryName = '';

    #[Locked]
    public string $currentSubcategoryName = '';

    #[Locked]
    public int $formKey = 0;

    #[Locked]
    public int $nextRowId = 1;

    public string $category_id = '';

    public string $subcategory_id = '';

    public string $sku = '';

    public string $name = '';

    public string $description = '';

    public array $specifications = [['label' => '', 'value' => '']];

    public array $variants = [];

    public array $variantImages = [];

    public array $options = [''];

    public array $pricing_tiers = [['slab' => '', 'price' => '', 'savings' => '']];

    public array $images = [];

    public array $removed_image_ids = [];

    public function updatedCategoryId(): void
    {
        $this->subcategory_id = '';
        $this->resetErrorBag('subcategory_id');
    }

    public function addSpecification(): void
    {
        $this->specifications[$this->nextRowId++] = ['label' => '', 'value' => ''];
    }

    public function removeSpecification(int $key): void
    {
        unset($this->specifications[$key]);
    }

    public function addVariant(): void
    {
        $this->variants[$this->nextRowId++] = ['label' => '', 'value' => '', 'image' => null];
    }

    public function removeVariant(int $key): void
    {
        unset($this->variants[$key]);
        unset($this->variantImages[$key]);
        $this->resetErrorBag("variants.$key.label");
        $this->resetErrorBag("variants.$key.value");
        $this->resetErrorBag("variants.$key.image");
        $this->resetErrorBag("variantImages.$key");
    }

    public function addOption(): void
    {
        $this->options[$this->nextRowId++] = '';
    }

    public function removeOption(int $key): void
    {
        unset($this->options[$key]);
    }

    public function addTier(): void
    {
        $this->pricing_tiers[$this->nextRowId++] = ['slab' => '', 'price' => '', 'savings' => ''];
    }

    public function removeTier(int $key): void
    {
        unset($this->pricing_tiers[$key]);
    }

    public function removeImage(int $id): void
    {
        if (collect($this->existingImages)->contains('id', $id) && ! in_array($id, $this->removed_image_ids, true)) {
            $this->removed_image_ids[] = $id;
        }
    }

    public function undoRemoveImage(int $id): void
    {
        $this->removed_image_ids = array_values(array_filter($this->removed_image_ids, fn ($removedId) => $removedId !== $id));
    }

    public function mount(ProductService $service, ?int $productId = null): void
    {
        if ($productId === null) {
            $this->sku = $service->nextSku();

            return;
        }

        $product = $service->edit($productId);
        $this->editingId = $productId;
        $this->category_id = $product['category_id'];
        $this->subcategory_id = $product['subcategory_id'];
        $this->currentCategoryName = $product['category_name'];
        $this->currentSubcategoryName = $product['subcategory_name'];
        $this->sku = $product['sku'];
        $this->name = $product['name'];
        $this->description = $product['description'];
        $this->specifications = $product['specifications'];
        $this->variants = $product['variants'];
        $this->options = $product['options'];
        $this->pricing_tiers = $product['pricing_tiers'];
        $this->existingImages = $product['images'];
        $this->nextRowId = max(count($this->specifications), count($this->variants), count($this->options), count($this->pricing_tiers)) + 1;
    }

    public function save(ProductService $service): void
    {
        $result = $service->save($this->editingId, $this->only(
            'category_id', 'subcategory_id', 'sku', 'name', 'description',
            'specifications', 'variants', 'variantImages', 'options', 'pricing_tiers', 'images', 'removed_image_ids',
        ));
        session()->flash('product_message', $result['message']);
        session()->flash('product_warning', $result['warning']);
        $this->redirectRoute('admin.products', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.product-form', app(ProductService::class)->form($this->category_id));
    }
}
