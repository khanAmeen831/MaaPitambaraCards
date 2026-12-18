<?php

namespace Tests\Feature;

use App\Livewire\Admin\Sliders;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Slider;
use App\Models\User;
use App\Services\SliderService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SliderManagementTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
        $this->category = Category::create(['name' => 'Cards', 'is_active' => true]);
    }

    private function image(string $name = 'slider.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=',
            true,
        ));
    }

    private function fields(): array
    {
        return [
            'category_id' => (string) $this->category->id,
            'label' => 'Featured',
            'heading' => 'Explore our cards',
            'sub_heading' => 'Find the right design for your occasion.',
            'button_text' => 'View cards',
        ];
    }

    public function test_admin_can_create_view_edit_and_soft_delete_slider(): void
    {
        Livewire::test(Sliders::class)
            ->set($this->fields())
            ->set('image', $this->image())
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Slider created.');

        $slider = Slider::firstOrFail();
        $this->assertEquals($this->category->id, $slider->category_id);
        $originalImage = $slider->image_path;
        Storage::disk('public')->assertExists($originalImage);
        $this->get(route('admin.sliders.show', $slider->id))
            ->assertOk()
            ->assertSee('Explore our cards')
            ->assertSee('Find the right design for your occasion.')
            ->assertSee('View cards')
            ->assertSee('Cards');
        $this->get('/admin/sliders/not-a-number')->assertNotFound();

        Livewire::test(Sliders::class)
            ->call('editSlider', $slider->id)
            ->assertSet('category_id', (string) $this->category->id)
            ->set('heading', 'New heading')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Slider updated.');
        $slider->refresh();
        $this->assertSame('New heading', $slider->heading);
        $this->assertSame($originalImage, $slider->image_path);
        Storage::disk('public')->assertExists($originalImage);

        Livewire::test(Sliders::class)
            ->call('editSlider', $slider->id)
            ->set('image', $this->image('replacement.png'))
            ->call('save')
            ->assertHasNoErrors();
        $slider->refresh();
        $this->assertNotSame($originalImage, $slider->image_path);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($slider->image_path);

        Livewire::test(Sliders::class)->call('deleteSlider', $slider->id)->assertSee('Slider deleted.');
        $this->assertSoftDeleted('sliders', ['id' => $slider->id]);
        Storage::disk('public')->assertExists($slider->image_path);
        $this->get(route('admin.sliders.show', $slider->id))->assertNotFound();
    }

    public function test_slider_validation_rejects_missing_fields_and_non_images(): void
    {
        Livewire::test(Sliders::class)
            ->call('save')
            ->assertHasErrors(['category_id', 'label', 'heading', 'sub_heading', 'button_text', 'image']);

        Livewire::test(Sliders::class)
            ->set($this->fields())
            ->set('image', UploadedFile::fake()->createWithContent('bad.txt', 'not an image'))
            ->call('save')
            ->assertHasErrors(['image']);
        Livewire::test(Sliders::class)
            ->set($this->fields())
            ->set('image', UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'))
            ->call('save')
            ->assertHasErrors(['image']);
        $this->assertDatabaseCount('sliders', 0);
    }

    public function test_only_active_main_categories_can_be_selected(): void
    {
        $inactive = Category::create(['name' => 'Inactive category', 'is_active' => false]);
        $child = Category::create(['name' => 'Subcategory', 'parent_id' => $this->category->id, 'is_active' => true]);
        $deleted = Category::create(['name' => 'Deleted category', 'is_active' => true]);
        $deleted->delete();

        Livewire::test(Sliders::class)
            ->assertSee('Cards')
            ->assertDontSee('Inactive category')
            ->assertDontSee('Subcategory')
            ->assertDontSee('Deleted category');

        foreach ([$inactive->id, $child->id, $deleted->id, 99999] as $invalidId) {
            Livewire::test(Sliders::class)
                ->set($this->fields())
                ->set('category_id', (string) $invalidId)
                ->set('image', $this->image())
                ->call('save')
                ->assertHasErrors(['category_id']);
        }

        $this->assertDatabaseCount('sliders', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('sliders'));
    }

    public function test_edit_requires_replacing_an_unavailable_category(): void
    {
        $slider = Slider::create(array_merge($this->fields(), ['image_path' => 'sliders/example.png']));
        $replacement = Category::create(['name' => 'Stationery', 'is_active' => true]);
        $this->category->update(['is_active' => false]);

        $this->get(route('admin.sliders.show', $slider->id))
            ->assertOk()
            ->assertSeeText('Cards (inactive)');

        Livewire::test(Sliders::class)
            ->call('editSlider', $slider->id)
            ->assertSee('Cards (unavailable; select another)')
            ->call('save')
            ->assertHasErrors(['category_id'])
            ->set('category_id', (string) $replacement->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals($replacement->id, $slider->fresh()->category_id);
    }

    public function test_deleted_category_remains_visible_on_slider_details(): void
    {
        $slider = Slider::create(array_merge($this->fields(), ['image_path' => 'sliders/example.png']));
        $this->category->delete();

        $this->get(route('admin.sliders.show', $slider->id))
            ->assertOk()
            ->assertSeeText('Cards (deleted)');

        Livewire::test(Sliders::class)
            ->call('editSlider', $slider->id)
            ->assertSee('Cards (unavailable; select another)')
            ->call('save')
            ->assertHasErrors(['category_id']);
    }

    public function test_upgrade_removes_legacy_button_url_column(): void
    {
        Schema::table('sliders', function (Blueprint $table): void {
            $table->string('button_url')->nullable();
        });

        $migration = require database_path('migrations/2026_12_18_000005_remove_button_url_from_sliders_table.php');
        $migration->up();

        $this->assertFalse(Schema::hasColumn('sliders', 'button_url'));
    }

    public function test_failed_update_cleans_up_newly_uploaded_image(): void
    {
        try {
            app(SliderService::class)->save(9999, array_merge($this->fields(), ['image' => $this->image()]));
            $this->fail('A missing slider must not be updated.');
        } catch (ModelNotFoundException) {
            $this->assertSame([], Storage::disk('public')->allFiles('sliders'));
        }
    }

    public function test_multiple_sliders_are_paginated(): void
    {
        foreach (range(1, 11) as $number) {
            Slider::create(array_merge($this->fields(), [
                'heading' => sprintf('Slide %02d', $number),
                'image_path' => 'sliders/example.png',
            ]));
        }

        Livewire::test(Sliders::class)
            ->assertSee('Slide 11')
            ->assertDontSee('Slide 01')
            ->call('nextPage')
            ->assertSee('Slide 01')
            ->assertDontSee('Slide 11');
    }

    public function test_admin_guard_is_required_for_slider_pages_and_mutations(): void
    {
        $slider = Slider::create(array_merge($this->fields(), ['image_path' => 'sliders/example.png']));
        Auth::guard('admin')->logout();
        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.sliders'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.sliders.show', $slider->id))->assertRedirect(route('admin.login'));

        $this->expectException(AuthenticationException::class);
        app(SliderService::class)->delete($slider->id);
    }
}
