<?php

namespace App\Livewire\Admin;

use App\Services\ClientService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class OurCustomers extends Component
{
    use WithFileUploads, WithPagination;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public string $currentImage = '';

    #[Locked]
    public int $imageInputKey = 0;

    public string $name = '';

    public string $specification = '';

    public $image = null;

    public string $message = '';

    public bool $warning = false;

    public function editClient(int $id, ClientService $service): void
    {
        $client = $service->edit($id);
        $this->editingId = $id;
        $this->name = $client->name;
        $this->specification = $client->specification;
        $this->currentImage = $client->image_path;
        $this->reset('image', 'message', 'warning');
        $this->imageInputKey++;
        $this->resetErrorBag();
    }

    public function save(ClientService $service): void
    {
        $this->reset('message', 'warning');
        $result = $service->save($this->editingId, $this->only('name', 'specification', 'image'));
        $this->resetForm();
        $this->resetPage();
        $this->message = $result['message'];
        $this->warning = $result['warning'];
    }

    public function deleteClient(int $id, ClientService $service): void
    {
        $result = $service->delete($id);
        if ($this->editingId === $id) {
            $this->resetForm();
        }

        $page = $service->listing()['clients'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }

        $this->message = $result['message'];
        $this->warning = $result['warning'];
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'currentImage', 'name', 'specification', 'image', 'message', 'warning');
        $this->imageInputKey++;
        $this->resetErrorBag();
    }

    public function render(): View
    {
        return view('livewire.admin.our-customers', app(ClientService::class)->listing());
    }
}
