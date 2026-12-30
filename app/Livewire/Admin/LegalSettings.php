<?php

namespace App\Livewire\Admin;

use App\Services\LegalPagesService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class LegalSettings extends Component
{
    public string $termsContent = '';

    public string $privacyContent = '';

    public string $message = '';

    public function mount(LegalPagesService $service): void
    {
        $content = $service->edit();
        $this->termsContent = $content['terms_content'];
        $this->privacyContent = $content['privacy_content'];
    }

    public function save(LegalPagesService $service): void
    {
        $this->reset('message');
        $service->save($this->only(['termsContent', 'privacyContent']));
        $this->message = 'Terms and Privacy pages updated.';
    }

    public function render()
    {
        return view('livewire.admin.legal-settings');
    }
}
