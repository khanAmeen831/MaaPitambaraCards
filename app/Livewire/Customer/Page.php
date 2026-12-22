<?php

namespace App\Livewire\Customer;

use App\Repositories\AboutPageRepository;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class Page extends Component
{
    #[Locked]
    public string $page;

    public function mount(string $page): void
    {
        abort_unless(in_array($page, ['about', 'customers', 'services-id', 'services-stationery', 'services-promo'], true), 404);
        $this->page = $page;
    }

    public function render()
    {
        return view('livewire.customer.page', [
            'about' => $this->page === 'about' ? app(AboutPageRepository::class)->get() : null,
        ]);
    }
}
