<?php

namespace App\Livewire\Admin;

use App\Services\ContactInquiryService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ContactInquiries extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showUnreadOnly = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleUnreadOnly(): void
    {
        $this->showUnreadOnly = ! $this->showUnreadOnly;
        $this->resetPage();
    }

    public function markAsRead(int $id, ContactInquiryService $service): void
    {
        $service->markAsRead($id);
    }

    public function render(): View
    {
        return view('livewire.admin.contact-inquiries', app(ContactInquiryService::class)->listing($this->search, $this->showUnreadOnly));
    }
}
