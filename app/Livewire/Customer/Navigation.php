<?php

namespace App\Livewire\Customer;

use App\Services\Customer\CatalogService;
use Livewire\Component;

class Navigation extends Component
{
    public function render()
    {
        return view('livewire.customer.navigation', app(CatalogService::class)->navigation());
    }
}
