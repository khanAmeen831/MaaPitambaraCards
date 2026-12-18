<?php

namespace App\Livewire\Admin;

use App\Services\SliderService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Sliders extends Component
{
    use WithFileUploads, WithPagination;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public string $currentImage = '';

    #[Locked]
    public int $imageInputKey = 0;

    #[Locked]
    public string $currentCategoryName = '';

    public string $category_id = '';

    public string $label = '';

    public string $heading = '';

    public string $sub_heading = '';

    public string $button_text = '';

    public $image = null;

    public string $message = '';

    public bool $warning = false;

    public function editSlider(int $id, SliderService $service): void
    {
        $slider = $service->edit($id);
        $this->editingId = $id;
        $this->category_id = $slider['category_id'];
        $this->currentCategoryName = $slider['category_name'];
        $this->label = $slider['label'];
        $this->heading = $slider['heading'];
        $this->sub_heading = $slider['sub_heading'];
        $this->button_text = $slider['button_text'];
        $this->currentImage = $slider['image_path'];
        $this->reset('image', 'message', 'warning');
        $this->imageInputKey++;
        $this->resetErrorBag();
    }

    public function save(SliderService $service): void
    {
        $this->reset('message', 'warning');
        $result = $service->save($this->editingId, $this->only('category_id', 'label', 'heading', 'sub_heading', 'button_text', 'image'));
        $this->resetForm();
        $this->message = $result['message'];
        $this->warning = $result['warning'];
        $this->resetPage();
    }

    public function deleteSlider(int $id, SliderService $service): void
    {
        $result = $service->delete($id);
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $page = $service->listing()['sliders'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }
        $this->warning = false;
        $this->message = $result['message'];
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'currentImage', 'currentCategoryName', 'category_id', 'label', 'heading', 'sub_heading', 'button_text', 'image');
        $this->imageInputKey++;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.sliders', app(SliderService::class)->listing());
    }
}
