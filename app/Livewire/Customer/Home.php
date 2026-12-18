<?php

namespace App\Livewire\Customer;

use App\Services\Customer\CatalogService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class Home extends Component
{
    public function render()
    {
        return view('livewire.customer.home', app(CatalogService::class)->home());
    }
}
