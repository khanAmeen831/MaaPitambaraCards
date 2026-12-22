<?php

namespace App\Livewire\Admin;

use App\Services\TestimonialService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Testimonials extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $editingId = null;

    public string $sectionLabel = '';

    public string $sectionHeading = '';

    public string $sectionDescription = '';

    public string $quote = '';

    public string $client_name = '';

    public string $organization = '';

    public string $message = '';

    public function mount(TestimonialService $service): void
    {
        $section = $service->section();
        $this->sectionLabel = $section->label;
        $this->sectionHeading = $section->heading;
        $this->sectionDescription = $section->description;
    }

    public function saveSection(TestimonialService $service): void
    {
        $this->reset('message');
        $service->saveSection($this->only('sectionLabel', 'sectionHeading', 'sectionDescription'));
        $this->message = 'Section content updated.';
    }

    public function editTestimonial(int $id, TestimonialService $service): void
    {
        $testimonial = $service->find($id);
        $this->editingId = $id;
        $this->quote = $testimonial->quote;
        $this->client_name = $testimonial->client_name;
        $this->organization = $testimonial->organization;
        $this->reset('message');
        $this->resetErrorBag();
    }

    public function saveTestimonial(TestimonialService $service): void
    {
        $this->reset('message');
        $editing = $this->editingId !== null;
        $service->save($this->editingId, $this->only('quote', 'client_name', 'organization'));
        $this->resetForm();
        $this->resetPage();
        $this->message = $editing ? 'Testimonial updated.' : 'Testimonial created.';
    }

    public function deleteTestimonial(int $id, TestimonialService $service): void
    {
        $service->delete($id);
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $page = $service->listing()['testimonials'];
        if ($page->currentPage() > $page->lastPage()) {
            $this->setPage($page->lastPage());
        }
        $this->message = 'Testimonial deleted.';
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'quote', 'client_name', 'organization');
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.testimonials', app(TestimonialService::class)->listing());
    }
}
