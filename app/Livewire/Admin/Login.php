<?php

namespace App\Livewire\Admin;

use App\Services\AdminAuthService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public function login(AdminAuthService $service): void
    {
        $result = $service->login($this->only('email', 'password'));
        $this->reset('password');
        $this->redirect($result['redirect']);
    }

    public function render()
    {
        return view('livewire.admin.login');
    }
}
