<?php

namespace App\Livewire\Customer;

use App\Repositories\ContactPageRepository;
use App\Services\ContactPageService;
use App\Services\Customer\EnquiryService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.customer')]
class Contact extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $message = '';

    public bool $acceptedTerms = false;

    public string $notice = '';

    public function submit(): void
    {
        $this->resetValidation();
        $result = app(EnquiryService::class)->submit('contact', $this->only(['name', 'phone', 'email', 'message']) + [
            'terms_accepted' => $this->acceptedTerms,
        ]);
        $this->reset('name', 'phone', 'email', 'message', 'acceptedTerms');
        $this->notice = $result['message'];
    }

    public function render()
    {
        $contactContent = app(ContactPageRepository::class)->get();

        return view('livewire.customer.contact', [
            'contactContent' => $contactContent,
            'mapUrl' => app(ContactPageService::class)->mapUrl($contactContent['map_query']),
        ]);
    }
}
