<?php

namespace App\Livewire\Customer;

use App\Services\Customer\CatalogService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class ProductDetails extends Component
{
    #[Locked]
    public int $productId;

    public string $option = '';

    public array $selectedVariants = [];

    public string $notice = '';

    public function mount(int $productId): void
    {
        $this->productId = $productId;
    }

    public function addToQuote(): void
    {
        $this->resetValidation();
        $this->notice = '';
        $this->notice = app(CatalogService::class)->addToQuote($this->productId, $this->option, $this->selectedVariants)['message'];
    }

    public function render()
    {
        return view('livewire.customer.product-details', app(CatalogService::class)->show($this->productId));
    }
}
