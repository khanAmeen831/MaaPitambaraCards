<?php

namespace Tests\Feature;

use App\Livewire\Admin\LegalSettings;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class LegalPagesManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');
    }

    public function test_admin_can_save_sanitized_terms_and_privacy_content_for_public_pages(): void
    {
        $this->get(route('customer.terms'))->assertOk()
            ->assertSee('Terms &amp; Conditions', false)
            ->assertSee('Terms & Conditions content has not been added yet.');
        $this->get(route('customer.privacy'))->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Privacy Policy content has not been added yet.');

        $this->admin();
        $this->get(route('admin.settings.legal'))->assertOk()
            ->assertSee('Terms &amp; Conditions', false)
            ->assertSee('Privacy Policy')
            ->assertSee('data-legal-editor="termsContent"', false)
            ->assertSee('data-legal-editor="privacyContent"', false);

        Livewire::test(LegalSettings::class)
            ->set('termsContent', '<h2>Terms</h2><p>Read carefully.</p><script>alert(1)</script><a href="javascript:alert(2)" onclick="alert(3)">unsafe link</a>')
            ->set('privacyContent', '<h2>Privacy</h2><p>We protect your data.</p><img src=x onerror=alert(1)>')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Terms and Privacy pages updated.');

        $this->assertDatabaseHas('legal_pages', [
            'id' => 1,
            'terms_content' => '<h2>Terms</h2><p>Read carefully.</p><a>unsafe link</a>',
            'privacy_content' => '<h2>Privacy</h2><p>We protect your data.</p>',
        ]);
        $this->get(route('customer.terms'))->assertOk()
            ->assertSee('<h2>Terms</h2>', false)
            ->assertSee('<p>Read carefully.</p>', false)
            ->assertDontSee('<script>', false)
            ->assertDontSee('javascript:', false)
            ->assertDontSee('onclick=', false);
        $this->get(route('customer.privacy'))->assertOk()
            ->assertSee('<h2>Privacy</h2>', false)
            ->assertSee('<p>We protect your data.</p>', false)
            ->assertDontSee('onerror=', false);
    }

    public function test_admin_can_manage_refund_and_shipping_policies_for_public_pages(): void
    {
        $this->admin();

        $this->get(route('admin.settings.refund'))->assertOk()
            ->assertSee('Refund &amp; Cancellation Policy', false);
        $this->get(route('admin.settings.shipping'))->assertOk()
            ->assertSee('Shipping / Delivery Policy');

        Livewire::test(LegalSettings::class, ['policy' => 'refund'])
            ->set('content', '<h2>Refunds</h2><p>Contact us before cancellation.</p><script>alert(1)</script>')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Refund & Cancellation Policy updated.');
        Livewire::test(LegalSettings::class, ['policy' => 'shipping'])
            ->set('content', '<h2>Delivery</h2><p>Ships within five days.</p>')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Shipping / Delivery Policy updated.');

        $this->assertDatabaseHas('legal_pages', [
            'id' => 1,
            'refund_content' => '<h2>Refunds</h2><p>Contact us before cancellation.</p>',
            'shipping_content' => '<h2>Delivery</h2><p>Ships within five days.</p>',
        ]);
        $this->get(route('customer.refund'))->assertOk()
            ->assertSee('Refund &amp; Cancellation Policy', false)
            ->assertSee('<h2>Refunds</h2>', false)
            ->assertDontSee('<script>', false);
        $this->get(route('customer.shipping'))->assertOk()
            ->assertSee('Shipping / Delivery Policy')
            ->assertSee('<h2>Delivery</h2>', false);
    }

    public function test_policy_editors_reject_empty_content_without_overwriting_saved_content(): void
    {
        $this->admin();
        Livewire::test(LegalSettings::class, ['policy' => 'refund'])
            ->set('content', '<p>Refund rules</p>')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(LegalSettings::class, ['policy' => 'refund'])
            ->set('content', '')
            ->call('save')
            ->assertHasErrors(['content' => 'required']);

        $this->assertDatabaseHas('legal_pages', [
            'id' => 1,
            'refund_content' => '<p>Refund rules</p>',
        ]);
    }

    public function test_empty_and_overlong_legal_content_is_rejected_without_changing_saved_content(): void
    {
        $this->admin();
        Livewire::test(LegalSettings::class)
            ->set('termsContent', '<p>Terms</p>')
            ->set('privacyContent', '<p>Privacy</p>')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(LegalSettings::class)->set('termsContent', '')->call('save')->assertHasErrors(['termsContent' => 'required']);
        Livewire::test(LegalSettings::class)->set('privacyContent', str_repeat('a', 50001))->call('save')->assertHasErrors(['privacyContent' => 'max']);

        $this->assertDatabaseHas('legal_pages', [
            'id' => 1,
            'terms_content' => '<p>Terms</p>',
            'privacy_content' => '<p>Privacy</p>',
        ]);
    }

    public function test_legal_settings_require_admin_authentication(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.settings.legal'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.settings.refund'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.settings.shipping'))->assertRedirect(route('admin.login'));

        $this->admin();
        $component = Livewire::test(LegalSettings::class)->set('termsContent', '<p>Unauthorized</p>');
        Auth::guard('admin')->logout();

        try {
            $component->call('save');
            $this->fail('An expired admin session must not update legal pages.');
        } catch (AuthenticationException $exception) {
            $this->assertSame(route('admin.login'), $exception->redirectTo(request()));
            $this->assertDatabaseHas('legal_pages', [
                'id' => 1,
                'terms_content' => '',
                'privacy_content' => '',
            ]);
        }
    }
}
