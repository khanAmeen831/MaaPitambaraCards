<?php

namespace App\Livewire\Admin;

use App\Services\AdminAuthService;
use Livewire\Component;

class Navigation extends Component
{
    public function logout(AdminAuthService $service): void
    {
        $result = $service->logout();
        $this->redirect($result['redirect']);
    }

    public function render()
    {
        return view('livewire.admin.navigation');
    }
}
