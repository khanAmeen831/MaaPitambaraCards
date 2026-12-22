<?php

namespace App\Livewire\Admin;

use App\Services\ContactPageService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ContactSettings extends Component
{
    public array $content = [];

    public string $message = '';

    public function mount(ContactPageService $service): void
    {
        $this->content = $service->edit();
    }

    public function save(ContactPageService $service): void
    {
        $this->reset('message');
        $service->save($this->only('content'));
        $this->message = 'Contact page updated.';
    }

    public function render()
    {
        return view('livewire.admin.contact-settings');
    }
}
