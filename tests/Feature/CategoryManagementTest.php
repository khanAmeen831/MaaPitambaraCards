<?php

namespace Tests\Feature;

use App\Livewire\Admin\Categories;
use App\Models\Admin;
use App\Models\Category;
use App\Models\User;
use App\Services\CategoryService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]), 'admin');
    }

    public function test_categories_have_an_index_for_listing_and_parent_selection(): void
    {
        $indexes = collect(Schema::getIndexes('categories'));
        $index = $indexes->firstWhere('name', 'categories_deleted_parent_name_active_index');

        $this->assertNotNull($index);
        $this->assertSame(['deleted_at', 'parent_id', 'name', 'is_active'], $index['columns']);
        $this->assertFalse($indexes->contains('name', 'categories_deleted_parent_name_index'));
    }

    public function test_admin_can_create_and_edit_categories_and_subcategories(): void
    {
        Livewire::test(Categories::class)
            ->set('name', '  Invitations  ')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Category created.');

        $parent = Category::where('name', 'Invitations')->firstOrFail();
        $this->assertTrue($parent->is_active);

        Livewire::test(Categories::class)
            ->set('name', 'Wedding')
            ->set('parent_id', (string) $parent->id)
            ->set('is_active', false)
            ->call('save')
            ->assertHasNoErrors();

        $child = Category::where('name', 'Wedding')->firstOrFail();
        $this->assertSame($parent->id, $child->parent_id);
        $this->assertFalse($child->is_active);

        Livewire::test(Categories::class)
            ->call('editCategory', $child->id)
            ->set('name', 'Wedding cards')
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Category updated.');
        $this->assertDatabaseHas('categories', [
            'id' => $child->id,
            'name' => 'Wedding cards',
            'parent_id' => $parent->id,
            'is_active' => true,
        ]);
    }

    public function test_listing_groups_subcategories_with_their_parents(): void
    {
        $alpha = Category::create(['name' => 'Alpha', 'is_active' => true]);
        $anotherAlpha = Category::create(['name' => 'Alpha', 'is_active' => true]);
        $beta = Category::create(['name' => 'Beta', 'is_active' => true]);
        $deleted = Category::create(['name' => 'Charlie', 'is_active' => true]);
        $alphaLast = Category::create(['name' => 'Zulu', 'parent_id' => $alpha->id, 'is_active' => true]);
        $alphaFirst = Category::create(['name' => 'Able', 'parent_id' => $alpha->id, 'is_active' => true]);
        $anotherChild = Category::create(['name' => 'Example', 'parent_id' => $anotherAlpha->id, 'is_active' => true]);
        $betaChild = Category::create(['name' => 'Aardvark', 'parent_id' => $beta->id, 'is_active' => true]);
        $orphanLast = Category::create(['name' => 'Zed', 'parent_id' => $deleted->id, 'is_active' => true]);
        $orphanFirst = Category::create(['name' => 'Baker', 'parent_id' => $deleted->id, 'is_active' => true]);
        $deleted->delete();

        Livewire::test(Categories::class)
            ->assertSeeInOrder(array_map(
                fn (Category $category) => 'wire:key="category-'.$category->id.'"',
                [$alpha, $alphaFirst, $alphaLast, $anotherAlpha, $anotherChild, $beta, $betaChild, $orphanFirst, $orphanLast],
            ), false)
            ->assertSee('Charlie (deleted)');
    }

    public function test_search_filters_individual_names_and_treats_wildcards_as_text(): void
    {
        $parent = Category::create(['name' => 'Wedding', 'is_active' => true]);
        $matchingChild = Category::create(['name' => 'Gold cards', 'parent_id' => $parent->id, 'is_active' => true]);
        $otherChild = Category::create(['name' => 'Silver cards', 'parent_id' => $parent->id, 'is_active' => true]);
        $percent = Category::create(['name' => 'Sale 50%', 'is_active' => true]);
        $percentChild = Category::create(['name' => 'Offers', 'parent_id' => $percent->id, 'is_active' => true]);
        $underscore = Category::create(['name' => 'Special_code', 'is_active' => true]);

        Livewire::test(Categories::class)
            ->set('search', ' gold ')
            ->assertSee('wire:key="category-'.$matchingChild->id.'"', false)
            ->assertDontSee('wire:key="category-'.$parent->id.'"', false)
            ->assertDontSee('wire:key="category-'.$otherChild->id.'"', false)
            ->set('search', '%')
            ->assertSee('wire:key="category-'.$percent->id.'"', false)
            ->assertSee('wire:key="category-'.$percentChild->id.'"', false)
            ->assertDontSee('wire:key="category-'.$underscore->id.'"', false)
            ->set('search', '_')
            ->assertSee('wire:key="category-'.$underscore->id.'"', false)
            ->assertDontSee('wire:key="category-'.$percent->id.'"', false)
            ->set('search', 'not found')
            ->assertSee('No categories match your search.');
    }

    public function test_searching_a_parent_includes_its_subcategories_but_not_unrelated_records(): void
    {
        $parent = Category::create(['name' => 'ID Cards & Lanyards', 'is_active' => true]);
        $firstChild = Category::create(['name' => 'Card Holder', 'parent_id' => $parent->id, 'is_active' => true]);
        $secondChild = Category::create(['name' => 'Dual Side', 'parent_id' => $parent->id, 'is_active' => false]);
        $deletedChild = Category::create(['name' => 'Deleted Child', 'parent_id' => $parent->id, 'is_active' => true]);
        $other = Category::create(['name' => 'Stationery', 'is_active' => true]);
        $otherChild = Category::create(['name' => 'Notebooks', 'parent_id' => $other->id, 'is_active' => true]);
        $deletedChild->delete();

        $list = Livewire::test(Categories::class)
            ->set('search', 'ID Cards & Lanyards')
            ->assertSee('wire:key="category-'.$parent->id.'"', false)
            ->assertSee('wire:key="category-'.$firstChild->id.'"', false)
            ->assertSee('wire:key="category-'.$secondChild->id.'"', false)
            ->assertDontSee('wire:key="category-'.$deletedChild->id.'"', false)
            ->assertDontSee('wire:key="category-'.$other->id.'"', false)
            ->assertDontSee('wire:key="category-'.$otherChild->id.'"', false);

        $parent->delete();
        $list->set('search', 'ID Cards')
            ->assertDontSee('wire:key="category-'.$parent->id.'"', false)
            ->assertSee('wire:key="category-'.$firstChild->id.'"', false)
            ->assertSee('wire:key="category-'.$secondChild->id.'"', false);
    }

    public function test_parent_search_respects_record_pagination(): void
    {
        $parent = Category::create(['name' => 'Invitations', 'is_active' => true]);
        $children = collect(range(1, 11))->map(fn (int $number) => Category::create([
            'name' => sprintf('Card %02d', $number),
            'parent_id' => $parent->id,
            'is_active' => true,
        ]));

        Livewire::test(Categories::class)
            ->set('search', 'Invitations')
            ->assertSee('wire:key="category-'.$parent->id.'"', false)
            ->assertSee('wire:key="category-'.$children[8]->id.'"', false)
            ->assertDontSee('wire:key="category-'.$children[9]->id.'"', false)
            ->call('nextPage')
            ->assertSee('wire:key="category-'.$children[9]->id.'"', false)
            ->assertSee('wire:key="category-'.$children[10]->id.'"', false)
            ->assertDontSee('wire:key="category-'.$parent->id.'"', false);
    }

    public function test_pagination_resets_for_search_and_handles_deleting_last_result_on_a_page(): void
    {
        $records = collect(range(1, 11))->map(fn (int $number) => Category::create([
            'name' => sprintf('Category %02d', $number),
            'is_active' => true,
        ]));

        $page = Livewire::test(Categories::class)
            ->assertSee('wire:key="category-'.$records[0]->id.'"', false)
            ->assertDontSee('wire:key="category-'.$records[10]->id.'"', false)
            ->call('nextPage')
            ->assertSee('wire:key="category-'.$records[10]->id.'"', false)
            ->assertDontSee('wire:key="category-'.$records[0]->id.'"', false)
            ->set('search', 'Category 01')
            ->assertSee('wire:key="category-'.$records[0]->id.'"', false)
            ->assertDontSee('wire:key="category-'.$records[10]->id.'"', false);

        $page->set('search', '')
            ->call('nextPage')
            ->call('deleteCategory', $records[10]->id)
            ->assertSee('wire:key="category-'.$records[0]->id.'"', false)
            ->assertDontSee('wire:key="category-'.$records[10]->id.'"', false)
            ->call('setPage', 99)
            ->assertSee('No categories on this page.')
            ->call('setPage', 1)
            ->assertSee('wire:key="category-'.$records[0]->id.'"', false);
        $this->assertSoftDeleted('categories', ['id' => $records[10]->id]);
    }

    public function test_statuses_are_independent(): void
    {
        $parent = Category::create(['name' => 'Parent', 'is_active' => true]);
        $child = Category::create(['name' => 'Child', 'parent_id' => $parent->id, 'is_active' => true]);

        Livewire::test(Categories::class)->call('toggleStatus', $parent->id)->assertSee('Category deactivated.');
        $this->assertFalse($parent->fresh()->is_active);
        $this->assertTrue($child->fresh()->is_active);

        Livewire::test(Categories::class)->call('toggleStatus', $child->id);
        $this->assertFalse($child->fresh()->is_active);
        Livewire::test(Categories::class)->call('toggleStatus', $parent->id);
        $this->assertTrue($parent->fresh()->is_active);
        $this->assertFalse($child->fresh()->is_active);
    }

    public function test_soft_deleting_parent_keeps_subcategories_and_they_remain_editable(): void
    {
        $parent = Category::create(['name' => 'Parent', 'is_active' => true]);
        $child = Category::create(['name' => 'Child', 'parent_id' => $parent->id, 'is_active' => true]);

        Livewire::test(Categories::class)
            ->call('deleteCategory', $parent->id)
            ->assertSee('Parent (deleted)')
            ->call('editCategory', $child->id)
            ->set('name', 'Edited child')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSoftDeleted('categories', ['id' => $parent->id]);
        $this->assertDatabaseHas('categories', [
            'id' => $child->id,
            'name' => 'Edited child',
            'parent_id' => $parent->id,
            'is_active' => true,
            'deleted_at' => null,
        ]);

        Livewire::test(Categories::class)
            ->set('name', 'New child')
            ->set('parent_id', (string) $parent->id)
            ->call('save')
            ->assertHasErrors(['parent_id']);

        Livewire::test(Categories::class)->call('deleteCategory', $child->id);
        $this->assertSoftDeleted('categories', ['id' => $child->id]);
    }

    public function test_invalid_hierarchies_and_empty_names_are_rejected(): void
    {
        $parent = Category::create(['name' => 'Parent', 'is_active' => true]);
        $child = Category::create(['name' => 'Child', 'parent_id' => $parent->id, 'is_active' => true]);
        $other = Category::create(['name' => 'Other', 'is_active' => true]);

        Livewire::test(Categories::class)->set('name', '   ')->call('save')->assertHasErrors(['name']);
        Livewire::test(Categories::class)->set('name', 'Invalid')->set('parent_id', (string) $child->id)->call('save')->assertHasErrors(['parent_id']);
        Livewire::test(Categories::class)->set('name', 'Invalid')->set('parent_id', '9999')->call('save')->assertHasErrors(['parent_id']);
        Livewire::test(Categories::class)->call('editCategory', $parent->id)->set('parent_id', (string) $other->id)->call('save')->assertHasErrors(['parent_id']);
        Livewire::test(Categories::class)->call('editCategory', $child->id)->set('parent_id', (string) $child->id)->call('save')->assertHasErrors(['parent_id']);

        $this->assertNull($parent->fresh()->parent_id);
        $this->assertSame($parent->id, $child->fresh()->parent_id);
    }

    public function test_admin_guard_is_required_for_page_and_mutations(): void
    {
        Auth::guard('admin')->logout();
        $this->actingAs(User::factory()->create(), 'web');
        $this->get(route('admin.categories'))->assertRedirect(route('admin.login'));

        $this->expectException(AuthenticationException::class);
        app(CategoryService::class)->save(null, ['name' => 'Forbidden', 'parent_id' => '', 'is_active' => true]);
    }
}
