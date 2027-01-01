<?php

namespace App\Livewire\School;

use App\Services\SchoolAuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.school')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public function mount(): void
    {
        if (Auth::guard('school')->check()) {
            $this->redirect(route('school.dashboard'));
        }
    }

    public function login(SchoolAuthService $service): void
    {
        $result = $service->login($this->only('email', 'password'));
        $this->reset('password');
        $this->redirect($result['redirect']);
    }

    public function render(): View
    {
        return view('livewire.school.login');
    }
}
