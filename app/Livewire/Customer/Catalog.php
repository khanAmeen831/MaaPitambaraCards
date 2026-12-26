<?php

namespace App\Livewire\Customer;

use App\Services\Customer\CatalogService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.customer')]
class Catalog extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $categoryId = null;

    #[Locked]
    public ?int $subcategoryId = null;

    public string $search = '';

    public function mount(?int $categoryId = null, ?int $subcategoryId = null): void
    {
        $this->categoryId = $categoryId;
        $this->subcategoryId = $subcategoryId;
        $this->search = trim(request()->validate(['search' => ['nullable', 'string']])['search'] ?? '');
    }

    public function render()
    {
        return view('livewire.customer.catalog', app(CatalogService::class)->listing($this->categoryId, $this->subcategoryId, $this->search));
    }
}
