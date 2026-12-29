<?php

namespace App\Livewire\Admin;

use App\Services\DisclaimerPageService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class DisclaimerSettings extends Component
{
    public string $content = '';

    public string $message = '';

    public function mount(DisclaimerPageService $service): void
    {
        $this->content = $service->edit();
    }

    public function save(DisclaimerPageService $service): void
    {
        $this->reset('message');
        $service->save($this->only('content'));
        $this->message = 'Disclaimer page updated.';
    }

    public function render()
    {
        return view('livewire.admin.disclaimer-settings');
    }
}
