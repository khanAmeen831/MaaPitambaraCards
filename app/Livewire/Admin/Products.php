<?php

namespace App\Livewire\Admin;

use App\Services\ProductService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Products extends Component
{
    use WithPagination;

    public string $message = '';

    public bool $warning = false;

    public function mount(): void
    {
        $this->message = session('product_message', '');
        $this->warning = session('product_warning', false);
    }

    public function deleteProduct(int $id, ProductService $service): void
    {
        $result = $service->delete($id);
        $page = $service->listing()['products'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }
        $this->warning = false;
        $this->message = $result['message'];
    }

    public function render()
    {
        return view('livewire.admin.products', app(ProductService::class)->listing());
    }
}
