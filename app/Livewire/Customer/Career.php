<?php

namespace App\Livewire\Customer;

use App\Repositories\CareerOpeningRepository;
use App\Services\Customer\EnquiryService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.customer')]
class Career extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $position = '';

    public string $experience = '';

    public $attachment = null;

    public string $notice = '';

    public function apply(string $position): void
    {
        $this->position = $position;
        $this->notice = '';
        $this->resetValidation();
        $this->dispatch('career-application-form-opened');
    }

    public function submit(): void
    {
        $this->resetValidation();
        $result = app(EnquiryService::class)->submit('career', $this->only(['name', 'phone', 'email', 'position', 'experience', 'attachment']));
        $this->reset('name', 'phone', 'email', 'position', 'experience', 'attachment');
        $this->notice = $result['message'];
    }

    public function render(): View
    {
        return view('livewire.customer.career', [
            'openings' => app(CareerOpeningRepository::class)->publicOpenings(),
        ]);
    }
}
