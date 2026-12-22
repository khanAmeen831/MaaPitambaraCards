<?php

namespace Tests\Feature;

use App\Livewire\Admin\WhyChooseUs;
use App\Models\Admin;
use App\Models\User;
use App\Services\WhyChooseUsService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class WhyChooseUsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_content_is_preserved_and_admin_can_manage_the_section_and_cards(): void
    {
        $this->get(route('customer.home'))->assertOk()
            ->assertSee('Trusted Quality')->assertSee('Why Businesses Choose Maa Pitambara Cards')
            ->assertSee('HD Color Accuracy')->assertSee('End-to-End Design');

        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');

        $this->get(route('admin.why-choose-us'))->assertOk()->assertSee('Section headings');
        Livewire::test(WhyChooseUs::class)
            ->set('sectionLabel', 'Our promise')
            ->set('sectionHeading', 'Why work with us')
            ->call('saveSection')->assertHasNoErrors()
            ->set('emoji', '🌟')
            ->set('heading', 'Great service')
            ->set('description', 'Made for you.')
            ->call('saveCard')->assertHasNoErrors()->assertSee('Card created.');

        $id = DB::table('why_choose_us_cards')->where('heading', 'Great service')->value('id');
        $this->assertNotNull($id);
        $this->get(route('customer.home'))->assertOk()->assertSee('Our promise')->assertSee('Why work with us')
            ->assertSee('🌟')->assertSee('Great service')->assertSee('Made for you.');

        Livewire::test(WhyChooseUs::class)
            ->call('editCard', $id)
            ->set('emoji', '💡')->set('heading', 'Updated service')->set('description', '<script>unsafe</script>')
            ->call('saveCard')->assertHasNoErrors()->assertSee('Card updated.');
        $this->get(route('customer.home'))->assertOk()->assertSee('💡')->assertSee('Updated service')
            ->assertSee('&lt;script&gt;unsafe&lt;/script&gt;', false)->assertDontSee('<script>unsafe</script>', false)
            ->assertDontSee('Great service');

        Livewire::test(WhyChooseUs::class)->call('deleteCard', $id)->assertSee('Card deleted.');
        $this->get(route('customer.home'))->assertDontSee('Updated service');
    }

    public function test_invalid_inputs_are_rejected_without_changing_content(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');

        Livewire::test(WhyChooseUs::class)
            ->set('sectionLabel', '')->set('sectionHeading', '')
            ->call('saveSection')->assertHasErrors(['sectionLabel', 'sectionHeading'])
            ->call('saveCard')->assertHasErrors(['emoji', 'heading', 'description']);
        Livewire::test(WhyChooseUs::class)
            ->set('emoji', str_repeat('x', 33))->set('heading', str_repeat('x', 256))
            ->set('description', str_repeat('x', 1001))
            ->call('saveCard')->assertHasErrors(['emoji', 'heading', 'description']);

        $this->assertDatabaseCount('why_choose_us_cards', 4);
        $this->assertDatabaseHas('why_choose_us_section', ['id' => 1, 'label' => 'Trusted Quality']);
    }

    public function test_admin_guard_is_required_for_management_and_mutations(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Auth::guard('admin')->logout();
        $this->get(route('admin.why-choose-us'))->assertRedirect(route('admin.login'));

        $this->expectException(AuthenticationException::class);
        app(WhyChooseUsService::class)->deleteCard(1);
    }
}
