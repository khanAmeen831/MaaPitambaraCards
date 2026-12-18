<?php

namespace App\Livewire\Admin;

use App\Services\CategoryService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Categories extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $editingId = null;

    public string $name = '';

    public string $parent_id = '';

    public bool $is_active = true;

    public string $message = '';

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function editCategory(int $id, CategoryService $service): void
    {
        $category = $service->edit($id);
        $this->editingId = $id;
        $this->name = $category['name'];
        $this->parent_id = $category['parent_id'];
        $this->is_active = $category['is_active'];
        $this->message = '';
        $this->resetErrorBag();
    }

    public function save(CategoryService $service): void
    {
        $this->message = '';
        $result = $service->save($this->editingId, $this->only('name', 'parent_id', 'is_active'));
        $this->resetForm();
        $this->message = $result['message'];
    }

    public function toggleStatus(int $id, CategoryService $service): void
    {
        $result = $service->toggle($id);
        if ($this->editingId === $id) {
            $this->is_active = $result['is_active'];
        }
        $this->message = $result['message'];
    }

    public function deleteCategory(int $id, CategoryService $service): void
    {
        $result = $service->delete($id);
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $page = $service->listing($this->editingId, $this->search)['categories'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }
        $this->message = $result['message'];
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'name', 'parent_id', 'is_active');
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.categories', app(CategoryService::class)->listing($this->editingId, $this->search));
    }
}
