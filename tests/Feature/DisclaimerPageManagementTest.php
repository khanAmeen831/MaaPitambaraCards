<?php

namespace Tests\Feature;

use App\Livewire\Admin\DisclaimerSettings;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class DisclaimerPageManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');
    }

    public function test_admin_can_save_disclaimer_content_shown_from_the_footer(): void
    {
        $content = '<p>First paragraph.</p><script>unsafe</script>';

        $this->get(route('customer.home'))->assertOk()
            ->assertSee('href="'.route('customer.disclaimer').'"', false)
            ->assertSeeInOrder(['Quick Links', 'Privacy Policy', 'Disclaimer', 'Terms & Conditions']);
        $this->get(route('customer.disclaimer'))->assertOk()
            ->assertSee('Disclaimer content has not been added yet.');

        $this->admin();
        $this->get(route('admin.settings.disclaimer'))->assertOk()
            ->assertSee('Settings')->assertSee('Disclaimer page')
            ->assertSee('data-legal-editor="content"', false)
            ->assertSee('href="'.route('admin.settings.disclaimer').'"', false);
        Livewire::test(DisclaimerSettings::class)
            ->set('content', $content)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Disclaimer page updated.');
        Livewire::test(DisclaimerSettings::class)->assertSet('content', '<p>First paragraph.</p>');

        $this->assertDatabaseHas('disclaimer_page', ['id' => 1, 'content' => '<p>First paragraph.</p>']);
        $this->get(route('customer.disclaimer'))->assertOk()
            ->assertSee('<p>First paragraph.</p>', false)
            ->assertDontSee('<script>unsafe</script>', false)
            ->assertSee('whitespace-pre-wrap', false)
            ->assertDontSee('Disclaimer content has not been added yet.');
    }

    public function test_empty_or_overlong_disclaimer_is_rejected_without_changing_content(): void
    {
        $this->admin();
        Livewire::test(DisclaimerSettings::class)->set('content', 'Existing disclaimer.')->call('save')->assertHasNoErrors();

        Livewire::test(DisclaimerSettings::class)->set('content', '')->call('save')->assertHasErrors(['content' => 'required']);
        Livewire::test(DisclaimerSettings::class)->set('content', str_repeat('a', 30001))->call('save')->assertHasErrors(['content' => 'max']);

        $this->assertDatabaseHas('disclaimer_page', ['id' => 1, 'content' => 'Existing disclaimer.']);
    }

    public function test_disclaimer_management_requires_admin_authentication(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.settings.disclaimer'))->assertRedirect(route('admin.login'));

        $this->admin();
        $component = Livewire::test(DisclaimerSettings::class)->set('content', 'Unauthorized change');
        Auth::guard('admin')->logout();

        try {
            $component->call('save');
            $this->fail('An expired admin session must not update the disclaimer.');
        } catch (AuthenticationException $exception) {
            $this->assertSame(route('admin.login'), $exception->redirectTo(request()));
            $this->assertDatabaseHas('disclaimer_page', ['id' => 1, 'content' => '']);
        }
    }
}
