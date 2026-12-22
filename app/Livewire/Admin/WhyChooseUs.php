<?php

namespace App\Livewire\Admin;

use App\Services\WhyChooseUsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class WhyChooseUs extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $editingId = null;

    public string $sectionLabel = '';

    public string $sectionHeading = '';

    public string $emoji = '';

    public string $heading = '';

    public string $description = '';

    public string $message = '';

    public function mount(WhyChooseUsService $service): void
    {
        $section = $service->section();
        $this->sectionLabel = $section->label;
        $this->sectionHeading = $section->heading;
    }

    public function saveSection(WhyChooseUsService $service): void
    {
        $this->reset('message');
        $service->saveSection($this->only('sectionLabel', 'sectionHeading'));
        $this->message = 'Section headings updated.';
    }

    public function editCard(int $id, WhyChooseUsService $service): void
    {
        $card = $service->card($id);
        $this->editingId = $id;
        $this->emoji = $card->emoji;
        $this->heading = $card->heading;
        $this->description = $card->description;
        $this->reset('message');
        $this->resetErrorBag();
    }

    public function saveCard(WhyChooseUsService $service): void
    {
        $this->reset('message');
        $editing = $this->editingId !== null;
        $service->saveCard($this->editingId, $this->only('emoji', 'heading', 'description'));
        $this->resetForm();
        $this->resetPage();
        $this->message = $editing ? 'Card updated.' : 'Card created.';
    }

    public function deleteCard(int $id, WhyChooseUsService $service): void
    {
        $service->deleteCard($id);
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $page = $service->listing()['cards'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }
        $this->message = 'Card deleted.';
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'emoji', 'heading', 'description');
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.why-choose-us', app(WhyChooseUsService::class)->listing());
    }
}
