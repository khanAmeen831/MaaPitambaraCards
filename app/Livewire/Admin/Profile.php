<?php

namespace App\Livewire\Admin;

use App\Services\AdminProfileService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Profile extends Component
{
    public string $name = '';

    public string $email = '';

    public string $message = '';

    public function mount(AdminProfileService $service): void
    {
        $profile = $service->profile();
        $this->name = $profile['name'];
        $this->email = $profile['email'];
    }

    public function save(AdminProfileService $service): void
    {
        $this->message = '';
        $result = $service->updateProfile($this->only('name', 'email'));
        $this->message = $result['message'];
    }

    public function render()
    {
        return view('livewire.admin.profile');
    }
}
