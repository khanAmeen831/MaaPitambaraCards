<?php

namespace Tests\Feature;

use App\Livewire\Admin\ChangePassword;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\Navigation;
use App\Livewire\Admin\Profile;
use App\Models\Admin;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attributes = []): Admin
    {
        return Admin::create(array_merge([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'initial-password',
        ], $attributes));
    }

    public function test_admin_routes_require_the_admin_guard(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        foreach (['admin.dashboard', 'admin.profile', 'admin.password'] as $route) {
            $this->get(route($route))->assertRedirect(route('admin.login'));
        }

        $this->get(route('admin.login'))->assertOk();
    }

    public function test_admin_can_login_and_logout_without_logging_out_web_user(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        Livewire::test(Login::class)
            ->set('email', $admin->email)
            ->set('password', 'initial-password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Manage your account');
        $this->get(route('admin.profile'))->assertOk();
        $this->get(route('admin.password'))->assertOk();

        Livewire::test(Navigation::class)->call('logout')->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_admin_navigation_links_use_livewire_navigation(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $html = $this->get(route('admin.dashboard'))->assertOk()->getContent();

        foreach (['admin.dashboard', 'admin.profile', 'admin.password'] as $route) {
            $href = preg_quote(route($route), '/');
            $this->assertSame(2, preg_match_all('/<a\b[^>]*href="'.$href.'"[^>]*wire:navigate(?:\s|>)/', $html));
        }
    }

    public function test_settings_navigation_groups_content_links_and_opens_for_selected_page(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $html = $this->get(route('admin.sliders'))->assertOk()->getContent();
        $settingsStart = strpos($html, '<details');
        $this->assertNotFalse($settingsStart);
        $settingsEnd = strpos($html, '</details>', $settingsStart);
        $this->assertNotFalse($settingsEnd);
        $settingsMenu = substr($html, $settingsStart, $settingsEnd - $settingsStart);
        $this->assertMatchesRegularExpression('/<details\b[^>]*\bopen\b/', $settingsMenu);

        foreach (['admin.settings.about', 'admin.settings.contact', 'admin.our-customers', 'admin.careers', 'admin.sliders', 'admin.why-choose-us', 'admin.testimonials'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $settingsMenu);
        }

        $this->assertStringContainsString('Settings', $settingsMenu);
        $this->assertStringContainsString('<svg', $settingsMenu);
    }

    public function test_invalid_credentials_are_rejected_and_repeated_attempts_are_throttled(): void
    {
        $this->admin();

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)
                ->set('email', 'admin@example.test')
                ->set('password', 'incorrect-password')
                ->call('login')
                ->assertHasErrors(['email']);
        }

        Livewire::test(Login::class)
            ->set('email', 'admin@example.test')
            ->set('password', 'initial-password')
            ->call('login')
            ->assertHasErrors(['email'])
            ->assertSee('Too many login attempts');
        $this->assertGuest('admin');
    }

    public function test_admin_can_update_profile_and_cannot_use_another_admin_email(): void
    {
        $admin = $this->admin();
        $this->admin(['email' => 'other@example.test']);
        $this->actingAs($admin, 'admin');

        Livewire::test(Profile::class)
            ->set('name', 'Updated Admin')
            ->set('email', 'other@example.test')
            ->call('save')
            ->assertHasErrors(['email']);

        Livewire::test(Profile::class)
            ->set('name', 'Updated Admin')
            ->set('email', 'updated@example.test')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Your profile has been updated.');

        $this->assertDatabaseHas('admins', [
            'id' => $admin->id,
            'name' => 'Updated Admin',
            'email' => 'updated@example.test',
        ]);
    }

    public function test_expired_admin_session_cannot_update_profile(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'admin');
        $profile = Livewire::test(Profile::class);
        Auth::guard('admin')->logout();

        try {
            $profile->set('name', 'Unauthorized Change')->call('save');
            $this->fail('An expired admin session must not update a profile.');
        } catch (AuthenticationException $exception) {
            $this->assertSame(route('admin.login'), $exception->redirectTo(request()));
            $this->assertSame('Admin', $admin->fresh()->name);
        }
    }

    public function test_password_change_requires_current_password_and_confirmation(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'admin');

        Livewire::test(ChangePassword::class)
            ->set('current_password', 'wrong-password')
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('save')
            ->assertHasErrors(['current_password']);
        $this->assertTrue(Hash::check('initial-password', $admin->fresh()->password));

        Livewire::test(ChangePassword::class)
            ->set('current_password', 'initial-password')
            ->set('password', 'new-password')
            ->set('password_confirmation', 'different-password')
            ->call('save')
            ->assertHasErrors(['password']);

        Livewire::test(ChangePassword::class)
            ->set('current_password', 'initial-password')
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Your password has been changed.');
        $this->assertTrue(Hash::check('new-password', $admin->fresh()->password));
    }

    public function test_admin_seeder_creates_a_hashed_password_and_does_not_overwrite_existing_admin(): void
    {
        config()->set('admin.seed.password', 'seed-password');
        $this->seed(AdminSeeder::class);
        $admin = Admin::where('email', 'admin@gmail.com')->firstOrFail();
        $this->assertSame('super admin', $admin->name);
        $this->assertTrue(Hash::check('seed-password', $admin->password));

        config()->set('admin.seed.password', 'another-password');
        $this->seed(AdminSeeder::class);
        $this->assertDatabaseCount('admins', 1);
        $this->assertTrue(Hash::check('seed-password', $admin->fresh()->password));
    }

    public function test_admin_seeder_requires_a_password(): void
    {
        config()->set('admin.seed.password', null);
        $this->expectException(RuntimeException::class);
        $this->seed(AdminSeeder::class);
    }
}
