<?php

namespace App\Livewire\Admin;

use App\Services\LegalPagesService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class LegalSettings extends Component
{
    #[Locked]
    public string $policy = 'legal';

    public string $termsContent = '';

    public string $privacyContent = '';

    public string $content = '';

    public string $message = '';

    public function mount(LegalPagesService $service, ?string $policy = null): void
    {
        $this->policy = $policy ?? 'legal';
        abort_unless(in_array($this->policy, ['legal', 'refund', 'shipping'], true), 404);

        if ($this->policy === 'legal') {
            $content = $service->edit();
            $this->termsContent = $content['terms_content'];
            $this->privacyContent = $content['privacy_content'];

            return;
        }

        $this->content = $service->editPolicy($this->policy);
    }

    public function save(LegalPagesService $service): void
    {
        $this->reset('message');

        if ($this->policy === 'legal') {
            $service->save($this->only(['termsContent', 'privacyContent']));
            $this->message = 'Terms and Privacy pages updated.';

            return;
        }

        $service->savePolicy($this->policy, $this->content);
        $this->message = $this->policy === 'refund'
            ? 'Refund & Cancellation Policy updated.'
            : 'Shipping / Delivery Policy updated.';
    }

    public function render()
    {
        return view('livewire.admin.legal-settings');
    }
}
