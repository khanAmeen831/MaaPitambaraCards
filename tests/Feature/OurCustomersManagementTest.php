<?php

namespace Tests\Feature;

use App\Livewire\Admin\OurCustomers;
use App\Models\Admin;
use App\Models\Client;
use App\Models\User;
use Database\Seeders\ClientSeeder;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class OurCustomersManagementTest extends TestCase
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

    private function image(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=',
            true,
        ));
    }

    public function test_admin_can_create_update_and_delete_clients_shown_on_the_customers_page(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin(), 'admin');

        Livewire::test(OurCustomers::class)
            ->set('name', 'Acme Clinic')
            ->set('specification', 'Healthcare')
            ->set('image', $this->image('clinic.png'))
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Client created.');

        $client = Client::query()->firstOrFail();
        $originalImage = $client->image_path;
        Storage::disk('public')->assertExists($originalImage);

        $this->get('/customers')
            ->assertOk()
            ->assertSee('Our Happy Clients')
            ->assertSee('Acme Clinic')
            ->assertSee('Healthcare')
            ->assertSee('src="/storage/'.$originalImage.'"', false);

        Livewire::test(OurCustomers::class)
            ->call('editClient', $client->id)
            ->set('name', 'Acme Health')
            ->set('specification', 'Primary care')
            ->set('image', $this->image('replacement.png'))
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Client updated.');

        $client->refresh();
        $replacementImage = $client->image_path;
        $this->assertNotSame($originalImage, $replacementImage);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($replacementImage);
        $this->get('/customers')->assertSee('Acme Health')->assertSee('Primary care')->assertDontSee('Acme Clinic');

        Livewire::test(OurCustomers::class)
            ->call('deleteClient', $client->id)
            ->assertSee('Client deleted.');

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
        Storage::disk('public')->assertMissing($replacementImage);
        $this->get('/customers')
            ->assertDontSee('Acme Health')
            ->assertSee('No clients have been added yet.');
    }

    public function test_client_details_and_image_are_validated(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin(), 'admin');

        Livewire::test(OurCustomers::class)
            ->call('save')
            ->assertHasErrors(['name', 'specification', 'image'])
            ->set('name', 'Acme Clinic')
            ->set('specification', 'Healthcare')
            ->set('image', UploadedFile::fake()->createWithContent('client.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'))
            ->call('save')
            ->assertHasErrors(['image']);

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_public_customers_show_only_the_eight_latest_records(): void
    {
        $older = Client::factory()->create(['name' => 'Older client', 'created_at' => '2025-01-02 00:00:00']);
        $clients = Client::factory()->count(8)->create(['created_at' => '2025-01-02 00:00:00']);
        $oldest = Client::factory()->create(['name' => 'Oldest client', 'created_at' => '2024-01-01 00:00:00']);

        $response = $this->get(route('customer.customers'))->assertOk();

        foreach ($clients as $client) {
            $response->assertSee('wire:key="client-'.$client->id.'"', false);
        }

        $response->assertDontSee('wire:key="client-'.$older->id.'"', false)
            ->assertDontSee('wire:key="client-'.$oldest->id.'"', false)
            ->assertDontSee('Customer pagination');
        preg_match_all('/wire:key="client-(\d+)"/', $response->getContent(), $matches);
        $this->assertCount(8, $matches[1]);
    }

    public function test_client_name_and_specification_are_escaped_on_the_public_page(): void
    {
        $name = '<script>alert("client")</script>';
        $specification = '<img src=x onerror=alert(1)>';
        Client::factory()->create([
            'name' => $name,
            'specification' => $specification,
        ]);

        $response = $this->get('/customers')->assertOk();

        $response->assertSee($name)
            ->assertSee($specification)
            ->assertDontSee($name, false)
            ->assertDontSee($specification, false);
    }

    public function test_customer_management_requires_the_admin_guard_even_after_the_page_is_loaded(): void
    {
        $this->get(route('admin.our-customers'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.our-customers'))->assertRedirect(route('admin.login'));

        $this->actingAs($this->admin(), 'admin');
        $component = Livewire::test(OurCustomers::class);
        Auth::guard('admin')->logout();

        try {
            $component->call('save');
            $this->fail('An expired admin session must not manage customers.');
        } catch (AuthenticationException $exception) {
            $this->assertSame(route('admin.login'), $exception->redirectTo(request()));
            $this->assertDatabaseCount('clients', 0);
        }
    }

    public function test_sample_client_seeder_copies_images_to_public_storage(): void
    {
        Storage::fake('public');

        $this->seed(ClientSeeder::class);

        $clients = Client::query()->get();
        $this->assertCount(6, $clients);
        foreach ($clients as $client) {
            Storage::disk('public')->assertExists($client->image_path);
        }
    }
}
