<?php

namespace Tests\Feature;

use App\Livewire\School\Dashboard;
use App\Livewire\School\Login;
use App\Models\Admin;
use App\Models\School;
use App\Models\User;
use Database\Seeders\SchoolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class SchoolAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_dashboard_requires_its_own_guard(): void
    {
        $this->get(route('school.dashboard'))->assertRedirect(route('school.login'));
        $this->get(route('school.login'))->assertOk()->assertSee('School login');
    }

    public function test_school_can_login_and_logout_without_logging_out_other_guards(): void
    {
        $school = School::factory()->create(['name' => 'Example School']);
        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'admin-password',
        ]);
        $user = User::factory()->create();
        $this->actingAs($user, 'web')->actingAs($admin, 'admin');

        Livewire::test(Login::class)
            ->set('email', $school->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('school.dashboard'));

        $this->assertAuthenticatedAs($school, 'school');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($user, 'web');
        $this->get(route('school.dashboard'))->assertOk()->assertSee('Welcome, Example School');

        Livewire::test(Dashboard::class)
            ->call('logout')
            ->assertRedirect(route('school.login'));

        $this->assertGuest('school');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_inactive_school_cannot_login(): void
    {
        $school = School::factory()->inactive()->create();

        Livewire::test(Login::class)
            ->set('email', $school->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['email'])
            ->assertSee('The provided credentials are incorrect.');

        $this->assertGuest('school');
    }

    public function test_school_login_attempts_are_rate_limited(): void
    {
        $school = School::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            Livewire::test(Login::class)
                ->set('email', $school->email)
                ->set('password', 'incorrect-password')
                ->call('login')
                ->assertHasErrors(['email']);
        }

        Livewire::test(Login::class)
            ->set('email', $school->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['email'])
            ->assertSee('Too many login attempts');

        $this->assertGuest('school');
    }

    public function test_school_seeder_creates_hashed_active_account_and_does_not_overwrite_it(): void
    {
        config()->set('school.seed.password', 'school-password');

        $this->seed(SchoolSeeder::class);

        $school = School::where('email', 'rosemary@gmail.com')->firstOrFail();
        $this->assertSame('Rose Mary', $school->name);
        $this->assertTrue($school->is_active);
        $this->assertTrue(Hash::check('school-password', $school->password));

        config()->set('school.seed.password', 'changed-password');
        $this->seed(SchoolSeeder::class);

        $this->assertDatabaseCount('schools', 1);
        $this->assertTrue(Hash::check('school-password', $school->fresh()->password));
    }

    public function test_school_seeder_requires_configured_password(): void
    {
        config()->set('school.seed.password', null);

        $this->expectException(RuntimeException::class);

        $this->seed(SchoolSeeder::class);
    }
}
