<?php

namespace App\Livewire\Customer;

use App\Repositories\AboutPageRepository;
use App\Repositories\ClientRepository;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.customer')]
class Page extends Component
{
    use WithPagination;

    private const CUSTOMER_PAGE_NAME = 'customer-clients';

    private const CUSTOMERS_PER_PAGE = 9;

    #[Locked]
    public string $page;

    #[Locked]
    public string $customerShuffleSeed = '';

    public function mount(string $page): void
    {
        abort_unless(in_array($page, ['about', 'customers', 'services-id', 'services-stationery', 'services-promo'], true), 404);
        $this->page = $page;

        if ($page === 'customers') {
            $this->customerShuffleSeed = Str::random(32);
        }
    }

    public function render()
    {
        return view('livewire.customer.page', [
            'about' => $this->page === 'about' ? app(AboutPageRepository::class)->get() : null,
            'clients' => $this->page === 'customers'
                ? app(ClientRepository::class)->paginateInShuffledOrder(
                    $this->customerShuffleSeed,
                    self::CUSTOMERS_PER_PAGE,
                    $this->getPage(self::CUSTOMER_PAGE_NAME),
                    self::CUSTOMER_PAGE_NAME,
                )
                : collect(),
        ]);
    }
}
