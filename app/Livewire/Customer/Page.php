<?php

namespace App\Livewire\Customer;

use App\Repositories\AboutPageRepository;
use App\Repositories\ClientRepository;
use App\Repositories\DisclaimerPageRepository;
use App\Repositories\LegalPagesRepository;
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
        abort_unless(in_array($page, ['about', 'customers', 'disclaimer', 'privacy', 'refund', 'shipping', 'services-id', 'services-stationery', 'services-promo', 'terms'], true), 404);
        $this->page = $page;
    }

    public function render()
    {
        $legalContent = in_array($this->page, ['terms', 'privacy', 'refund', 'shipping'], true)
            ? app(LegalPagesRepository::class)->get()[$this->page.'_content']
            : '';

        return view('livewire.customer.page', [
            'about' => $this->page === 'about' ? app(AboutPageRepository::class)->get() : null,
            'disclaimer' => $this->page === 'disclaimer' ? app(DisclaimerPageRepository::class)->get() : null,
            'legalContent' => $legalContent,
            'clients' => $this->page === 'customers'
                ? app(ClientRepository::class)->latestForShowcase()
                : collect(),
        ]);
    }
}
