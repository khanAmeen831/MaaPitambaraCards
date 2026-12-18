<?php

namespace App\Livewire\Admin;

use App\Services\SliderService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class SliderDetails extends Component
{
    #[Locked]
    public int $sliderId;

    public function mount(int $sliderId): void
    {
        $this->sliderId = $sliderId;
    }

    public function render()
    {
        return view('livewire.admin.slider-details', app(SliderService::class)->show($this->sliderId));
    }
}
