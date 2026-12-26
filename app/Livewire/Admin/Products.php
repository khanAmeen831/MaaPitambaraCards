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

    public string $search = '';

    public function mount(): void
    {
        $this->message = session('product_message', '');
        $this->warning = session('product_warning', false);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deleteProduct(int $id, ProductService $service): void
    {
        $result = $service->delete($id);
        $page = $service->listing($this->search)['products'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }
        $this->warning = $result['warning'];
        $this->message = $result['message'];
    }

    public function render()
    {
        return view('livewire.admin.products', app(ProductService::class)->listing($this->search));
    }
}
