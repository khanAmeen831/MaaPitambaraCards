<?php

namespace App\Livewire\Admin;

use App\Services\ProductService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ProductDetails extends Component
{
    #[Locked]
    public int $productId;

    public function mount(int $productId): void
    {
        $this->productId = $productId;
    }

    public function render()
    {
        return view('livewire.admin.product-details', app(ProductService::class)->show($this->productId));
    }
}
