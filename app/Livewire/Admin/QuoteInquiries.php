<?php

namespace App\Livewire\Admin;

use App\Services\QuoteInquiryService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class QuoteInquiries extends Component
{
    use WithPagination;

    public string $search = '';

    #[Locked]
    public ?array $selectedInquiry = null;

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

    public function viewInquiry(int $id, QuoteInquiryService $service): void
    {
        $this->selectedInquiry = $service->details($id);
    }

    public function closeInquiry(): void
    {
        $this->selectedInquiry = null;
    }

    public function markAsRead(int $id, QuoteInquiryService $service): void
    {
        $service->markAsRead($id);

        if ($this->selectedInquiry !== null && $this->selectedInquiry['id'] === $id) {
            $this->selectedInquiry['is_read'] = true;
        }
    }

    public function render(): View
    {
        return view('livewire.admin.quote-inquiries', app(QuoteInquiryService::class)->listing($this->search, $this->showUnreadOnly));
    }
}
