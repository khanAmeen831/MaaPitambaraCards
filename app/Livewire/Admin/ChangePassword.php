<?php

namespace App\Livewire\Admin;

use App\Services\AdminProfileService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ChangePassword extends Component
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $message = '';

    public function save(AdminProfileService $service): void
    {
        $this->message = '';
        $result = $service->changePassword($this->only('current_password', 'password', 'password_confirmation'));
        $this->reset('current_password', 'password', 'password_confirmation');
        $this->message = $result['message'];
    }

    public function render()
    {
        return view('livewire.admin.change-password');
    }
}
