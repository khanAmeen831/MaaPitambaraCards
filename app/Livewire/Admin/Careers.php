<?php

namespace App\Livewire\Admin;

use App\Services\CareerOpeningService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Careers extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $editingId = null;

    public string $title = '';

    public string $label = '';

    public string $description = '';

    public bool $is_active = true;

    public string $message = '';

    public function editOpening(int $id, CareerOpeningService $service): void
    {
        $opening = $service->edit($id);
        $this->editingId = $opening->id;
        $this->title = $opening->title;
        $this->label = $opening->label;
        $this->description = $opening->description;
        $this->is_active = $opening->is_active;
        $this->message = '';
        $this->resetErrorBag();
    }

    public function save(CareerOpeningService $service): void
    {
        $result = $service->save($this->editingId, $this->only('title', 'label', 'description', 'is_active'));
        $this->resetForm();
        $this->resetPage();
        $this->message = $result['message'];
    }

    public function deleteOpening(int $id, CareerOpeningService $service): void
    {
        $result = $service->delete($id);
        if ($this->editingId === $id) {
            $this->resetForm();
        }

        $page = $service->listing()['openings'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }

        $this->message = $result['message'];
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'title', 'label', 'description', 'is_active');
        $this->resetErrorBag();
    }

    public function render(): View
    {
        return view('livewire.admin.careers', app(CareerOpeningService::class)->listing());
    }
}
