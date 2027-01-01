<?php

namespace Tests\Feature;

use App\Livewire\Admin\QuoteInquiries;
use App\Models\Admin;
use App\Services\QuoteInquiryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class QuoteInquiriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_quote_inquiries_with_details_and_latest_first(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('contact', 'Contact Sender', ['message' => 'Contact message'], '2026-12-22 10:00:00');
        $this->createInquiry('quote', 'Older Buyer', [
            'category_name' => 'Stationery',
            'quantity' => 100,
            'items' => [['id' => 1, 'name' => 'Notebook', 'sku' => 'NOTE-100', 'option' => 'A4', 'available' => true]],
        ], '2026-12-22 11:00:00');
        $this->createInquiry('quote', 'Newest Buyer', [
            'company' => 'Example Company',
            'category_name' => 'Identity Cards',
            'quantity' => 500,
            'items' => [['id' => 2, 'name' => 'Custom ID Card', 'sku' => 'CARD-200', 'option' => 'Portrait', 'available' => true]],
            'message' => '<script>alert(1)</script>',
        ], '2026-12-23 10:00:00', 'customer-enquiries/quote-attachment.pdf');
        $newestInquiryId = (int) DB::table('customer_enquiries')->where('name', 'Newest Buyer')->value('id');

        $this->get(route('admin.quote-inquiries'))
            ->assertOk()
            ->assertSeeInOrder(['Newest Buyer', 'Older Buyer'])
            ->assertSee('View')
            ->assertSee('Mark as read')
            ->assertDontSee('Example Company')
            ->assertDontSee('Custom ID Card')
            ->assertDontSee('Contact Sender');
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.quote-inquiries'));

        Livewire::test(QuoteInquiries::class)
            ->assertSee('Newest Buyer')
            ->assertSee('Recent quote requests')
            ->call('viewInquiry', $newestInquiryId)
            ->assertSee('Example Company')
            ->assertSee('Identity Cards')
            ->assertSee('500')
            ->assertSee('Custom ID Card')
            ->assertSee('SKU: CARD-200')
            ->assertSee('Portrait')
            ->assertSee('Download attachment')
            ->assertSee(route('admin.quote-inquiries.attachment', $newestInquiryId))
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->call('closeInquiry')
            ->assertDontSee('Example Company');
    }

    public function test_quote_inquiries_page_requires_admin_authentication(): void
    {
        $this->get(route('admin.quote-inquiries'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.quote-inquiries.attachment', 1))->assertRedirect(route('admin.login'));
    }

    public function test_quote_search_matches_request_details_and_resets_pagination(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');

        for ($index = 1; $index <= 11; $index++) {
            $this->createInquiry('quote', sprintf('Buyer %02d', $index), [
                'category_name' => 'Cards',
                'quantity' => 100,
                'items' => [['id' => $index, 'name' => sprintf('Quote item %02d', $index), 'option' => 'Standard', 'available' => true]],
                'message' => sprintf('Topic %02d', $index),
            ], now()->subMinutes($index)->format('Y-m-d H:i:s'));
        }

        Livewire::test(QuoteInquiries::class)
            ->call('nextPage')
            ->assertSee('Buyer 11')
            ->set('search', 'Quote item 01')
            ->assertSee('Buyer 01')
            ->assertDontSee('Buyer 11')
            ->set('search', 'Buyer 11')
            ->assertSee('Buyer 11')
            ->assertDontSee('Buyer 01')
            ->set('search', 'no matching inquiry')
            ->assertSee('No quote inquiries match your search.');
    }

    public function test_admin_can_mark_a_quote_inquiry_as_read(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('quote', 'Unread Buyer', [
            'category_name' => 'Cards',
            'quantity' => 100,
            'items' => [],
        ], '2026-12-23 10:00:00');
        $this->createInquiry('quote', 'Already Read Buyer', [
            'category_name' => 'Cards',
            'quantity' => 100,
            'items' => [],
        ], '2026-12-22 10:00:00');
        DB::table('customer_enquiries')->where('name', 'Already Read Buyer')->update(['is_read' => true]);
        $this->createInquiry('contact', 'Unread Contact', ['message' => 'Contact message'], '2026-12-21 10:00:00');
        $inquiryId = (int) DB::table('customer_enquiries')->where('type', 'quote')->value('id');

        Livewire::test(QuoteInquiries::class)
            ->assertSee('1 unread quote inquiry')
            ->assertSee('Mark as read')
            ->call('markAsRead', $inquiryId)
            ->assertSee('0 unread quote inquiries')
            ->assertDontSee('Mark as read');

        $this->assertDatabaseHas('customer_enquiries', [
            'id' => $inquiryId,
            'is_read' => true,
        ]);
    }

    public function test_clicking_unread_count_filters_quote_inquiries_and_can_show_all(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('quote', 'Unread Buyer', [
            'category_name' => 'Cards',
            'quantity' => 100,
            'items' => [],
        ], '2026-12-23 10:00:00');
        $this->createInquiry('quote', 'Read Buyer', [
            'category_name' => 'Cards',
            'quantity' => 100,
            'items' => [],
        ], '2026-12-22 10:00:00');
        DB::table('customer_enquiries')->where('name', 'Read Buyer')->update(['is_read' => true]);
        $this->createInquiry('contact', 'Unread Contact', ['message' => 'Contact message'], '2026-12-21 10:00:00');

        Livewire::test(QuoteInquiries::class)
            ->assertSee('1 unread quote inquiry')
            ->assertSee('wire:click="toggleUnreadOnly"', false)
            ->assertSee('Unread Buyer')
            ->assertSee('Read Buyer')
            ->call('toggleUnreadOnly')
            ->assertSet('showUnreadOnly', true)
            ->assertSee('Unread Buyer')
            ->assertDontSee('Read Buyer')
            ->assertSee('Showing unread quote inquiries only.')
            ->call('toggleUnreadOnly')
            ->assertSet('showUnreadOnly', false)
            ->assertSee('Read Buyer')
            ->assertDontSee('Unread Contact');
    }

    public function test_quote_actions_do_not_access_contact_inquiries(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('contact', 'Contact Sender', ['message' => 'Contact message'], '2026-12-22 10:00:00', 'customer-enquiries/contact.pdf');
        $contactInquiryId = (int) DB::table('customer_enquiries')->where('type', 'contact')->value('id');

        try {
            app(QuoteInquiryService::class)->markAsRead($contactInquiryId);
            $this->fail('A contact inquiry must not be marked as read through quote actions.');
        } catch (ModelNotFoundException $exception) {
            $this->assertDatabaseHas('customer_enquiries', [
                'id' => $contactInquiryId,
                'is_read' => false,
            ]);
        }

        $this->get(route('admin.quote-inquiries.attachment', $contactInquiryId))->assertNotFound();
    }

    public function test_admin_can_download_an_attachment_for_a_quote_inquiry(): void
    {
        Storage::fake('local');
        $path = 'customer-enquiries/request.pdf';
        Storage::disk('local')->put($path, 'Quote attachment contents');
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('quote', 'Buyer with attachment', [
            'category_name' => 'Cards',
            'quantity' => 100,
            'items' => [],
        ], '2026-12-23 10:00:00', $path);
        $inquiryId = (int) DB::table('customer_enquiries')->where('type', 'quote')->value('id');

        $this->get(route('admin.quote-inquiries.attachment', $inquiryId))
            ->assertOk()
            ->assertDownload("quote-attachment-{$inquiryId}.pdf");
    }

    public function test_attachment_route_returns_not_found_when_quote_file_is_missing(): void
    {
        Storage::fake('local');
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->createInquiry('quote', 'Buyer with missing attachment', [
            'category_name' => 'Cards',
            'quantity' => 100,
            'items' => [],
        ], '2026-12-23 10:00:00', 'customer-enquiries/missing.pdf');
        $inquiryId = (int) DB::table('customer_enquiries')->where('type', 'quote')->value('id');

        $this->get(route('admin.quote-inquiries.attachment', $inquiryId))->assertNotFound();
    }

    public function test_quote_inquiries_are_paginated_in_newest_first_order(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');

        for ($index = 1; $index <= 11; $index++) {
            $this->createInquiry('quote', "Buyer {$index}", [
                'category_name' => 'Cards',
                'quantity' => 100,
                'items' => [],
            ], now()->subMinutes($index)->format('Y-m-d H:i:s'));
        }

        Livewire::test(QuoteInquiries::class)
            ->assertSeeInOrder(['Buyer 1', 'Buyer 10'])
            ->assertDontSee('Buyer 11')
            ->assertSee('Page 1 of 2')
            ->call('nextPage')
            ->assertSee('Buyer 11')
            ->assertSee('Page 2 of 2');
    }

    /**
     * @param  array<string, mixed>  $details
     */
    private function createInquiry(string $type, string $name, array $details, string $createdAt, ?string $attachmentPath = null): void
    {
        DB::table('customer_enquiries')->insert([
            'type' => $type,
            'name' => $name,
            'phone' => '+91 98765 43210',
            'email' => 'buyer@example.test',
            'details' => json_encode($details, JSON_THROW_ON_ERROR),
            'attachment_path' => $attachmentPath,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
