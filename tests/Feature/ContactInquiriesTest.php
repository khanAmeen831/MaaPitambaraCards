<?php

namespace Tests\Feature;

use App\Livewire\Admin\ContactInquiries;
use App\Models\Admin;
use App\Services\ContactInquiryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class ContactInquiriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_contact_inquiries_in_newest_first_order(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('contact', 'Older Sender', 'Older message', '2026-12-20 10:00:00');
        $this->createInquiry('quote', 'Quote Sender', 'Quote details', '2026-12-22 10:00:00');
        $this->createInquiry('contact', 'Newest Sender', '<script>alert(1)</script>', '2026-12-23 10:00:00');

        $this->get(route('admin.contact-inquiries'))
            ->assertOk()
            ->assertSeeInOrder(['Newest Sender', 'Older Sender'])
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Quote Sender');
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.contact-inquiries'));

        Livewire::test(ContactInquiries::class)
            ->assertSee('Newest Sender')
            ->assertSee('Recent messages');
    }

    public function test_contact_inquiries_page_requires_admin_authentication(): void
    {
        $this->get(route('admin.contact-inquiries'))->assertRedirect(route('admin.login'));
    }

    public function test_contact_search_matches_messages_and_resets_pagination(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');

        for ($index = 1; $index <= 11; $index++) {
            $this->createInquiry(
                'contact',
                sprintf('Sender %02d', $index),
                sprintf('Topic %02d', $index),
                now()->subMinutes($index)->format('Y-m-d H:i:s'),
                sprintf('+91 98765 432%02d', $index),
                sprintf('sender%02d@example.test', $index),
            );
        }

        Livewire::test(ContactInquiries::class)
            ->call('nextPage')
            ->assertSee('Sender 11')
            ->set('search', 'Sender 01')
            ->assertSee('Sender 01')
            ->assertDontSee('Sender 11')
            ->set('search', 'Topic 11')
            ->assertSee('Sender 11')
            ->assertDontSee('Sender 01')
            ->set('search', 'sender01@example.test')
            ->assertSee('Sender 01')
            ->assertDontSee('Sender 11')
            ->set('search', '43202')
            ->assertSee('Sender 02')
            ->assertDontSee('Sender 01')
            ->set('search', 'no matching inquiry')
            ->assertSee('No contact inquiries match your search.');
    }

    public function test_clicking_unread_count_filters_contact_inquiries_and_can_show_all(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');

        for ($index = 1; $index <= 11; $index++) {
            $this->createInquiry(
                'contact',
                sprintf('Sender %02d', $index),
                sprintf('Topic %02d', $index),
                now()->subMinutes($index)->format('Y-m-d H:i:s'),
            );
        }
        DB::table('customer_enquiries')->where('type', 'contact')->update(['is_read' => true]);
        DB::table('customer_enquiries')->where('name', 'Sender 01')->update(['is_read' => false]);
        $this->createInquiry('quote', 'Unread Quote', 'Quote topic', now()->format('Y-m-d H:i:s'));

        Livewire::test(ContactInquiries::class)
            ->assertSee('1 unread contact inquiry')
            ->assertSee('wire:click="toggleUnreadOnly"', false)
            ->call('nextPage')
            ->assertSee('Sender 11')
            ->call('toggleUnreadOnly')
            ->assertSet('showUnreadOnly', true)
            ->assertSee('Sender 01')
            ->assertDontSee('Sender 11')
            ->assertSee('Showing unread contact inquiries only.')
            ->call('toggleUnreadOnly')
            ->assertSet('showUnreadOnly', false)
            ->assertSee('Sender 02')
            ->assertDontSee('Sender 11')
            ->call('nextPage')
            ->assertSee('Sender 11');
    }

    public function test_admin_can_mark_an_inquiry_as_read_and_unread_count_updates(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('contact', 'Unread Sender', 'Please contact me.', '2026-12-23 10:00:00');
        $inquiryId = (int) DB::table('customer_enquiries')->where('type', 'contact')->value('id');

        Livewire::test(ContactInquiries::class)
            ->assertSee('1 unread contact inquiry')
            ->assertSee('Mark as read')
            ->call('markAsRead', $inquiryId)
            ->assertSee('0 unread contact inquiries')
            ->assertSee('Read')
            ->assertDontSee('Mark as read');

        $this->assertDatabaseHas('customer_enquiries', [
            'id' => $inquiryId,
            'is_read' => true,
        ]);
    }

    public function test_mark_as_read_rejects_non_contact_inquiries(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('quote', 'Quote Sender', 'Quote details', '2026-12-23 10:00:00');
        $inquiryId = (int) DB::table('customer_enquiries')->where('type', 'quote')->value('id');

        try {
            app(ContactInquiryService::class)->markAsRead($inquiryId);
            $this->fail('A non-contact inquiry must not be marked as read here.');
        } catch (ModelNotFoundException $exception) {
            $this->assertDatabaseHas('customer_enquiries', [
                'id' => $inquiryId,
                'is_read' => false,
            ]);
        }
    }

    public function test_contact_inquiries_are_paginated_in_newest_first_order(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');

        for ($index = 1; $index <= 11; $index++) {
            $this->createInquiry(
                'contact',
                "Inquiry {$index}",
                "Message {$index}",
                now()->subMinutes($index)->format('Y-m-d H:i:s'),
            );
        }

        Livewire::test(ContactInquiries::class)
            ->assertSeeInOrder(['Inquiry 1', 'Inquiry 10'])
            ->assertDontSee('Inquiry 11')
            ->assertSee('Page 1 of 2')
            ->call('nextPage')
            ->assertSee('Inquiry 11')
            ->assertSee('Page 2 of 2');
    }

    private function createInquiry(
        string $type,
        string $name,
        string $message,
        string $createdAt,
        string $phone = '+91 98765 43210',
        string $email = 'sender@example.test',
    ): void {
        DB::table('customer_enquiries')->insert([
            'type' => $type,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'details' => json_encode(['message' => $message], JSON_THROW_ON_ERROR),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
