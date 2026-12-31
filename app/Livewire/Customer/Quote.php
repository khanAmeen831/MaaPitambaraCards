<?php

namespace App\Livewire\Customer;

use App\Services\Customer\CatalogService;
use App\Services\Customer\EnquiryService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.customer')]
class Quote extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $company = '';

    public string $category_id = '';

    public string $quantity = '';

    public string $message = '';

    public bool $acceptedTerms = false;

    public $attachment = null;

    public string $notice = '';

    public function removeItem(int $id): void
    {
        app(CatalogService::class)->removeFromQuote($id);
    }

    public function submit(): void
    {
        $this->resetValidation();
        $result = app(EnquiryService::class)->submit('quote', $this->only(['name', 'phone', 'email', 'company', 'category_id', 'quantity', 'message', 'attachment']) + [
            'terms_accepted' => $this->acceptedTerms,
        ]);
        $this->reset('name', 'phone', 'email', 'company', 'category_id', 'quantity', 'message', 'acceptedTerms', 'attachment');
        $this->notice = $result['message'];
    }

    public function render()
    {
        return view('livewire.customer.quote', app(CatalogService::class)->listing(null) + app(CatalogService::class)->quoteItems());
    }
}
