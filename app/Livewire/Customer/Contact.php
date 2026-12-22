<?php

namespace App\Livewire\Customer;

use App\Repositories\ContactPageRepository;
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

    public string $notice = '';

    public function submit(): void
    {
        $this->resetValidation();
        $result = app(EnquiryService::class)->submit('contact', $this->only(['name', 'phone', 'email', 'message']));
        $this->reset('name', 'phone', 'email', 'message');
        $this->notice = $result['message'];
    }

    public function render()
    {
        return view('livewire.customer.contact', [
            'contactContent' => app(ContactPageRepository::class)->get(),
        ]);
    }
}
