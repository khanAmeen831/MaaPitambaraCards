<?php

namespace Tests\Feature;

use App\Livewire\Admin\Testimonials;
use App\Models\Admin;
use App\Models\User;
use App\Services\TestimonialService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class TestimonialManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');
    }

    public function test_admin_manages_section_and_testimonials_shown_on_homepage(): void
    {
        $this->get(route('customer.home'))->assertOk()
            ->assertSee('Client Stories')->assertSee('What Our Clients Say')
            ->assertSee('Our printed stationery brought a consistent, polished look to our business.');
        $this->admin();
        $this->get(route('admin.testimonials'))->assertOk()->assertSee('Section content');

        Livewire::test(Testimonials::class)
            ->set('sectionLabel', 'Reviews')
            ->set('sectionHeading', 'Our customers')
            ->set('sectionDescription', 'Their experiences')
            ->call('saveSection')->assertHasNoErrors()
            ->set('quote', 'Excellent work')->set('client_name', 'Alex')->set('organization', 'Example Co')
            ->call('saveTestimonial')->assertHasNoErrors()->assertSee('Testimonial created.');

        $id = DB::table('testimonials')->where('quote', 'Excellent work')->value('id');
        $this->assertNotNull($id);
        $this->get(route('customer.home'))->assertOk()->assertSee('Reviews')->assertSee('Our customers')
            ->assertSee('Their experiences')->assertSee('Excellent work')->assertSee('Alex')->assertSee('Example Co');

        Livewire::test(Testimonials::class)
            ->call('editTestimonial', $id)
            ->set('quote', '<script>unsafe</script>')->set('client_name', 'Pat')->set('organization', '')
            ->call('saveTestimonial')->assertHasNoErrors()->assertSee('Testimonial updated.');
        $this->get(route('customer.home'))->assertOk()->assertSee('&lt;script&gt;unsafe&lt;/script&gt;', false)
            ->assertDontSee('<script>unsafe</script>', false)->assertSee('Pat')->assertDontSee('Example Co');

        Livewire::test(Testimonials::class)->call('deleteTestimonial', $id)->assertSee('Testimonial deleted.');
        $this->get(route('customer.home'))->assertDontSee('Pat');
    }

    public function test_validation_rejects_invalid_input_and_optional_fields_can_be_cleared(): void
    {
        $this->admin();
        Livewire::test(Testimonials::class)
            ->set('sectionLabel', '')->set('sectionHeading', '')
            ->call('saveSection')->assertHasErrors(['sectionLabel', 'sectionHeading'])
            ->call('saveTestimonial')->assertHasErrors(['quote', 'client_name']);
        Livewire::test(Testimonials::class)
            ->set('quote', str_repeat('x', 1001))->set('client_name', str_repeat('x', 256))
            ->set('organization', str_repeat('x', 256))
            ->call('saveTestimonial')->assertHasErrors(['quote', 'client_name', 'organization']);
        $this->assertDatabaseCount('testimonials', 3);

        Livewire::test(Testimonials::class)
            ->set('sectionDescription', '')->call('saveSection')->assertHasNoErrors()
            ->set('quote', 'Wonderful')->set('client_name', 'Sam')->set('organization', '')
            ->call('saveTestimonial')->assertHasNoErrors();
        $this->get(route('customer.home'))->assertSee('Wonderful')
            ->assertDontSee('Sample testimonials shown below.');
    }

    public function test_zero_or_one_testimonial_does_not_show_carousel_controls(): void
    {
        $this->admin();
        foreach (DB::table('testimonials')->pluck('id') as $id) {
            Livewire::test(Testimonials::class)->call('deleteTestimonial', $id);
        }
        $this->get(route('customer.home'))->assertOk()->assertDontSee('testimonials-heading', false);

        Livewire::test(Testimonials::class)
            ->set('quote', 'Only one')->set('client_name', 'Sam')->call('saveTestimonial')->assertHasNoErrors();
        $this->get(route('customer.home'))->assertOk()->assertSee('Only one')
            ->assertDontSee('Previous testimonial')->assertDontSee('Play testimonials');
    }

    public function test_admin_guard_is_required_for_management_and_mutations(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Auth::guard('admin')->logout();
        $this->get(route('admin.testimonials'))->assertRedirect(route('admin.login'));

        $this->expectException(AuthenticationException::class);
        app(TestimonialService::class)->delete(1);
    }
}
