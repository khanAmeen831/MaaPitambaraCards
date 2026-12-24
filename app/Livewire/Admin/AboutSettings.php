<?php

namespace App\Livewire\Admin;

use App\Services\AboutPageService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class AboutSettings extends Component
{
    use WithFileUploads;

    public array $content = [];

    public $storyImage = null;

    public $image = null;

    #[Locked]
    public ?string $currentStoryImage = null;

    #[Locked]
    public ?string $currentImage = null;

    #[Locked]
    public int $imageInputKey = 0;

    public string $message = '';

    public bool $warning = false;

    public function mount(AboutPageService $service): void
    {
        $page = $service->edit();
        $this->content = $page['content'];
        $this->currentStoryImage = $page['story_image_path'];
        $this->currentImage = $page['image_path'];
    }

    public function save(AboutPageService $service): void
    {
        $this->reset('message', 'warning');
        $result = $service->save($this->only('content', 'storyImage', 'image'));
        $page = $service->edit();
        $this->currentStoryImage = $page['story_image_path'];
        $this->currentImage = $page['image_path'];
        $this->reset('storyImage', 'image');
        $this->imageInputKey++;
        $this->message = $result['message'];
        $this->warning = $result['warning'];
    }

    public function render()
    {
        return view('livewire.admin.about-settings');
    }
}
