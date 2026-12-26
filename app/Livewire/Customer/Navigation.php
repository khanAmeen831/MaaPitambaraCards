<?php

namespace App\Livewire\Customer;

use App\Services\Customer\CatalogService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Navigation extends Component
{
    #[Validate('required|string|max:100')]
    public string $search = '';

    public function performSearch(): void
    {
        $this->validate();
        $this->redirect(route('customer.catalog', ['search' => trim($this->search)]), navigate: true);
    }

    public function render()
    {
        return view('livewire.customer.navigation', app(CatalogService::class)->navigation());
    }
}
