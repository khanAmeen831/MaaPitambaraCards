<?php

namespace Tests\Feature;

use App\Livewire\Admin\Careers;
use App\Livewire\Customer\Career;
use App\Models\Admin;
use App\Models\CareerOpening;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class CareersManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'initial-password',
        ]);
    }

    public function test_admin_can_create_update_and_remove_public_career_openings(): void
    {
        $this->actingAs($this->admin(), 'admin');

        Livewire::test(Careers::class)
            ->set('title', 'Senior Graphic Designer')
            ->set('label', 'Example role')
            ->set('description', 'Create print-ready artwork and campaign mockups.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Career opening created.');

        $opening = CareerOpening::query()->firstOrFail();
        $this->assertSame('Senior Graphic Designer', $opening->title);
        $this->get(route('customer.career'))
            ->assertOk()
            ->assertSee('Example role')
            ->assertSee('Senior Graphic Designer')
            ->assertSee('Create print-ready artwork and campaign mockups.')
            ->assertSee('Apply Now');

        Livewire::test(Careers::class)
            ->call('editOpening', $opening->id)
            ->set('label', 'Full-time position')
            ->set('title', 'Production Artist')
            ->set('description', 'Prepare files for production.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Career opening updated.');

        $this->assertDatabaseHas('career_openings', [
            'id' => $opening->id,
            'label' => 'Full-time position',
            'title' => 'Production Artist',
            'description' => 'Prepare files for production.',
        ]);
        $this->get(route('customer.career'))
            ->assertSee('Full-time position')
            ->assertSee('Production Artist')
            ->assertDontSee('Senior Graphic Designer');

        Livewire::test(Careers::class)
            ->call('deleteOpening', $opening->id)
            ->assertSee('Career opening deleted.');

        $this->assertDatabaseMissing('career_openings', ['id' => $opening->id]);
        $this->get(route('customer.career'))
            ->assertDontSee('Production Artist')
            ->assertSee('There are no open positions at this time.');
    }

    public function test_public_applications_only_accept_a_currently_listed_opening(): void
    {
        $opening = CareerOpening::factory()->create(['title' => 'Production Artist']);
        $application = [
            'name' => 'Applicant',
            'phone' => '1234567890',
            'email' => 'applicant@example.test',
            'experience' => 'Three years of print production.',
        ];

        Livewire::test(Career::class)
            ->call('apply', 'Production Artist')
            ->assertDispatched('career-application-form-opened')
            ->set($application)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('Your submission has been saved.');

        $this->assertDatabaseHas('customer_enquiries', [
            'type' => 'career',
            'email' => 'applicant@example.test',
        ]);
        $enquiry = DB::table('customer_enquiries')->where('type', 'career')->first();
        $this->assertSame('Production Artist', json_decode($enquiry->details, true, flags: JSON_THROW_ON_ERROR)['position']);

        CareerOpening::query()->delete();

        Livewire::test(Career::class)
            ->call('apply', $opening->title)
            ->set($application)
            ->call('submit')
            ->assertHasErrors(['position']);

        $this->assertDatabaseCount('customer_enquiries', 1);
    }

    public function test_admin_can_deactivate_openings_and_public_page_shows_active_openings_newest_first(): void
    {
        $olderActiveOpening = CareerOpening::factory()->create([
            'title' => 'Older active opening',
            'created_at' => now()->subDays(2),
        ]);
        $openingToDeactivate = CareerOpening::factory()->create([
            'title' => 'Older opening',
            'created_at' => now()->subDay(),
        ]);
        CareerOpening::factory()->create([
            'title' => 'Newest opening',
            'created_at' => now(),
        ]);
        $inactiveOpening = CareerOpening::factory()->create([
            'title' => 'Inactive opening',
            'is_active' => false,
            'created_at' => now()->addDay(),
        ]);
        $this->actingAs($this->admin(), 'admin');

        Livewire::test(Careers::class)
            ->call('editOpening', $openingToDeactivate->id)
            ->assertSet('is_active', true)
            ->set('is_active', false)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('career_openings', [
            'id' => $openingToDeactivate->id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('career_openings', [
            'id' => $inactiveOpening->id,
            'is_active' => false,
        ]);
        $this->get(route('customer.career'))
            ->assertOk()
            ->assertSeeInOrder(['Newest opening', $olderActiveOpening->title])
            ->assertDontSee('Older opening')
            ->assertDontSee('Inactive opening');

        Livewire::test(Career::class)
            ->call('apply', 'Inactive opening')
            ->set([
                'name' => 'Applicant',
                'phone' => '1234567890',
                'email' => 'applicant@example.test',
            ])
            ->call('submit')
            ->assertHasErrors(['position']);

        $this->assertDatabaseCount('customer_enquiries', 0);
    }

    public function test_career_opening_fields_are_required_and_titles_must_be_unique(): void
    {
        CareerOpening::factory()->create(['title' => 'Production Artist']);
        $this->actingAs($this->admin(), 'admin');

        Livewire::test(Careers::class)
            ->call('save')
            ->assertHasErrors(['title', 'description']);

        Livewire::test(Careers::class)
            ->set('label', '')
            ->set('title', 'Valid title')
            ->set('description', 'Valid description.')
            ->call('save')
            ->assertHasErrors(['label']);

        Livewire::test(Careers::class)
            ->set('title', 'Production Artist')
            ->set('description', 'Another production role.')
            ->call('save')
            ->assertHasErrors(['title']);

        $this->assertDatabaseCount('career_openings', 1);
    }

    public function test_admin_guard_is_required_for_career_management_actions(): void
    {
        $this->get(route('admin.careers'))->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.careers'))->assertRedirect(route('admin.login'));

        $this->actingAs($this->admin(), 'admin');
        $component = Livewire::test(Careers::class)
            ->set('title', 'Unauthorized opening')
            ->set('description', 'Must not be saved.');
        Auth::guard('admin')->logout();

        try {
            $component->call('save');
            $this->fail('An expired admin session must not manage career openings.');
        } catch (AuthenticationException $exception) {
            $this->assertSame(route('admin.login'), $exception->redirectTo(request()));
            $this->assertDatabaseCount('career_openings', 0);
        }
    }

    public function test_public_career_content_is_html_escaped(): void
    {
        CareerOpening::factory()->create([
            'label' => '<em>Open role</em>',
            'title' => '<script>alert("role")</script>',
            'description' => '<img src=x onerror=alert(1)>',
        ]);

        $response = $this->get(route('customer.career'))->assertOk();

        $response->assertSee('&lt;script&gt;alert(&quot;role&quot;)&lt;/script&gt;', false)
            ->assertSee('&lt;em&gt;Open role&lt;/em&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert("role")</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }
}
