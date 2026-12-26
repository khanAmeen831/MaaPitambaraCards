<?php

namespace Tests\Feature;

use App\Livewire\Admin\ContactSettings;
use App\Models\Admin;
use App\Models\User;
use App\Services\ContactPageService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class ContactPageManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');
    }

    public function test_admin_can_update_the_contact_page_and_shared_footer(): void
    {
        $this->get(route('customer.contact'))->assertOk()
            ->assertSee('Get in touch')->assertSee('Bulk Inquiries')->assertSee('Send a Message')
            ->assertSee('Indore, Madhya Pradesh, India')->assertSee('tel:+919826012345')
            ->assertDontSee('aria-label="Facebook"', false);

        $this->admin();
        $this->get(route('admin.settings.contact'))->assertOk()
            ->assertSee('Contact page')->assertSee('Settings')
            ->assertSee('Social media links')->assertSee('Facebook URL')
            ->assertSee('Google Maps review URL');
        Livewire::test(ContactSettings::class)
            ->set('content.hero_label', 'Talk to us')
            ->set('content.hero_heading', 'Contact our team')
            ->set('content.hero_description', 'We are here to help.')
            ->set('content.business_heading', 'Our office')
            ->set('content.business_description', '<script>unsafe</script>')
            ->set('content.bulk_heading', 'Bulk orders')
            ->set('content.bulk_description', 'Ask for a quote.')
            ->set('content.quote_link_text', 'Request pricing')
            ->set('content.form_heading', 'Write to us')
            ->set('content.name_label', 'Full name')
            ->set('content.phone_label', 'Your telephone')
            ->set('content.email_label', 'Your email')
            ->set('content.message_label', 'Your enquiry')
            ->set('content.submit_label', 'Submit enquiry')
            ->set('content.map_heading', 'Find our office')
            ->set('content.map_description', 'Our approximate location.')
            ->set('content.map_query', 'Bhopal, India')
            ->set('content.reach_heading', 'Contact details')
            ->set('content.address', 'Bhopal, India')
            ->set('content.phone', '+91 98765 43210')
            ->set('content.email', 'hello@example.test')
            ->set('content.hours', 'Monday to Friday')
            ->set('content.facebook_url', 'https://facebook.example/mpc')
            ->set('content.instagram_url', 'https://instagram.example/mpc')
            ->set('content.youtube_url', 'https://youtube.example/mpc')
            ->set('content.linkedin_url', 'https://linkedin.example/mpc')
            ->set('content.whatsapp_url', 'https://wa.me/919876543210')
            ->set('content.google_maps_url', 'https://maps.google.com/?cid=123')
            ->call('save')->assertHasNoErrors()->assertSee('Contact page updated.');

        $this->get(route('customer.contact'))->assertOk()
            ->assertSee('Talk to us')->assertSee('Contact our team')->assertSee('We are here to help.')
            ->assertSee('Our office')->assertSee('&lt;script&gt;unsafe&lt;/script&gt;', false)
            ->assertDontSee('<script>unsafe</script>', false)
            ->assertSee('Bulk orders')->assertSee('Ask for a quote.')->assertSee('Request pricing')
            ->assertSee('Write to us')->assertSee('Full name')->assertSee('Your telephone')
            ->assertSee('Your email')->assertSee('Your enquiry')->assertSee('Submit enquiry')
            ->assertSee('Find our office')->assertSee('Our approximate location.')
            ->assertSee('q=Bhopal%2C%20India', false);
        foreach (['customer.home', 'customer.about', 'customer.contact'] as $route) {
            $response = $this->get(route($route))->assertOk()->assertSee('Contact details')
                ->assertSee('Bhopal, India')->assertSee('+91 98765 43210')
                ->assertSee('href="tel:+919876543210"', false)
                ->assertSee('href="mailto:hello@example.test"', false)
                ->assertSee('href="https://facebook.example/mpc" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('href="https://instagram.example/mpc" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('href="https://youtube.example/mpc" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('href="https://linkedin.example/mpc" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('href="https://wa.me/919876543210" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('href="https://maps.google.com/?cid=123" target="_blank" rel="noopener noreferrer"', false)
                ->assertSee('aria-label="Rate us on Google Maps"', false)
                ->assertSee('Support')->assertSeeInOrder(['Support', 'Monday to Friday'])
                ->assertSee('aria-label="Back to top"', false)
                ->assertSee('@scroll.window.throttle.100ms', false);

            $response->assertSee('Social Platform');
            $this->assertSame(2, substr_count($response->getContent(), 'href="https://facebook.example/mpc"'));
            $this->assertSame(2, substr_count($response->getContent(), 'href="https://maps.google.com/?cid=123"'));
        }
    }

    public function test_invalid_content_is_rejected_without_changing_the_page(): void
    {
        $this->admin();
        Livewire::test(ContactSettings::class)->call('save')->assertHasNoErrors();

        Livewire::test(ContactSettings::class)
            ->set('content.hero_heading', '')
            ->set('content.phone', '1-----')
            ->set('content.email', 'invalid')
            ->set('content.map_query', '')
            ->set('content.facebook_url', 'javascript:alert(1)')
            ->set('content.instagram_url', 'http://instagram.example/mpc')
            ->set('content.google_maps_url', 'javascript:alert(1)')
            ->call('save')->assertHasErrors(['content.hero_heading', 'content.phone', 'content.email', 'content.map_query', 'content.facebook_url', 'content.instagram_url', 'content.google_maps_url']);
        Livewire::test(ContactSettings::class)->set('content.phone', 'javascript:123')
            ->call('save')->assertHasErrors(['content.phone']);
        Livewire::test(ContactSettings::class)->set('content.map_query', 'https://example.test/map')
            ->call('save')->assertHasErrors(['content.map_query']);

        $this->get(route('customer.contact'))->assertSee('Contact Us')->assertSee('tel:+919826012345');
    }

    public function test_admin_can_save_a_google_maps_embed_url_for_the_contact_page(): void
    {
        $mapUrl = 'https://www.google.com/maps/embed?pb=!4v1798021916517!6m8!1m7!1sJanT_cjPOEuiZNhtiFatXA!2m2!1d26.23296301662508!2d78.17487521190165!3f23.698613883155907!4f-8.434227529559337!5f0.7820865974627469';
        $this->admin();

        Livewire::test(ContactSettings::class)
            ->set('content.map_query', $mapUrl)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Contact page updated.');

        $this->assertSame($mapUrl, app(ContactPageService::class)->edit()['map_query']);
        $this->get(route('customer.contact'))
            ->assertOk()
            ->assertSee('src="'.$mapUrl.'"', false);
    }

    public function test_admin_authentication_is_required_for_editing_and_saving(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Auth::guard('admin')->logout();
        $this->get(route('admin.settings.contact'))->assertRedirect(route('admin.login'));

        $this->expectException(AuthenticationException::class);
        app(ContactPageService::class)->save([]);
    }
}
