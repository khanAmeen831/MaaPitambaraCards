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
        abort_unless(in_array($page, ['about', 'customers', 'disclaimer', 'privacy', 'services-id', 'services-stationery', 'services-promo', 'terms'], true), 404);
        $this->page = $page;
    }

    public function render()
    {
        return view('livewire.customer.page', [
            'about' => $this->page === 'about' ? app(AboutPageRepository::class)->get() : null,
            'disclaimer' => $this->page === 'disclaimer' ? app(DisclaimerPageRepository::class)->get() : null,
            'legalContent' => match ($this->page) {
                'terms' => app(LegalPagesRepository::class)->get()['terms_content'],
                'privacy' => app(LegalPagesRepository::class)->get()['privacy_content'],
                default => '',
            },
            'clients' => $this->page === 'customers'
                ? app(ClientRepository::class)->latestForShowcase()
                : collect(),
        ]);
    }
}
