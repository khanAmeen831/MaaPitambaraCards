<?php

namespace Tests\Feature;

use App\Livewire\Admin\AboutSettings;
use App\Models\Admin;
use App\Models\User;
use App\Services\AboutPageService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AboutPageManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->actingAs(Admin::create([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'test-password',
        ]), 'admin');
    }

    private function image(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=',
            true,
        ));
    }

    public function test_admin_can_update_all_about_content_and_replace_the_image(): void
    {
        Storage::fake('public');
        $this->get(route('customer.about'))->assertOk()
            ->assertSee('Weaving the Creativity...')->assertSee('1,500+')
            ->assertSee('Our Mission &amp; Quality Promise', false)
            ->assertSee('Reliable pan-India dispatch')->assertSee('customer/logo.webp');

        $this->admin();
        $this->get(route('admin.settings.about'))->assertOk()->assertSee('Settings')->assertSee('About page');
        Livewire::test(AboutSettings::class)
            ->set('content.story_label', 'Our history')
            ->set('content.story_heading', 'A new story')
            ->set('content.story_description', '<script>unsafe</script>')
            ->set('content.stats.0.value', '25+')
            ->set('content.stats.0.label', 'Years serving you')
            ->set('content.mission_heading', 'Our promise')
            ->set('content.mission_description', 'Made with care.')
            ->set('content.highlights.0', 'Designed locally')
            ->set('content.image_alt', 'Our team')
            ->set('content.image_caption', 'Made for you.')
            ->set('storyImage', $this->image('story-first.png'))
            ->set('image', $this->image('first.png'))
            ->call('save')->assertHasNoErrors()->assertSee('About page updated.');

        $firstStory = DB::table('about_page')->value('story_image_path');
        $first = DB::table('about_page')->value('image_path');
        Storage::disk('public')->assertExists($firstStory);
        Storage::disk('public')->assertExists($first);
        $this->get(route('customer.about'))->assertOk()->assertSee('Our history')->assertSee('A new story')
            ->assertSee('&lt;script&gt;unsafe&lt;/script&gt;', false)->assertDontSee('<script>unsafe</script>', false)
            ->assertSee('25+')->assertSee('Years serving you')->assertSee('Our promise')->assertSee('Made with care.')
            ->assertSee('Designed locally')->assertSee('Our team')->assertSee('Made for you.')
            ->assertSee('storage/'.$firstStory)->assertSee('storage/'.$first);

        Livewire::test(AboutSettings::class)
            ->set('image', $this->image('second.png'))
            ->call('save')->assertHasNoErrors();
        $this->assertSame($firstStory, DB::table('about_page')->value('story_image_path'));
        $second = DB::table('about_page')->value('image_path');
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);
        Storage::disk('public')->assertExists($firstStory);

        Livewire::test(AboutSettings::class)
            ->set('storyImage', $this->image('story-second.png'))
            ->call('save')->assertHasNoErrors();
        $secondStory = DB::table('about_page')->value('story_image_path');
        $this->assertNotSame($firstStory, $secondStory);
        $this->assertSame($second, DB::table('about_page')->value('image_path'));
        Storage::disk('public')->assertMissing($firstStory);
        Storage::disk('public')->assertExists($secondStory);
        Storage::disk('public')->assertExists($second);
        $this->get(route('customer.about'))->assertSee('storage/'.$secondStory)->assertSee('storage/'.$second)->assertSee('A new story');
        $this->get(route('customer.contact'))->assertOk()->assertSee('Made with care.');
    }

    public function test_invalid_content_and_images_are_not_saved(): void
    {
        Storage::fake('public');
        $this->admin();
        Livewire::test(AboutSettings::class)
            ->set('content.story_heading', '')
            ->set('content.stats.0.value', '')
            ->set('content.highlights.1', '')
            ->set('storyImage', UploadedFile::fake()->createWithContent('invalid-story.txt', 'not an image'))
            ->set('image', UploadedFile::fake()->createWithContent('invalid.txt', 'not an image'))
            ->call('save')->assertHasErrors(['content.story_heading', 'content.stats.0.value', 'content.highlights.1', 'storyImage', 'image']);

        $this->get(route('customer.about'))->assertSee('Weaving the Creativity...')->assertSee('10+');
        $this->assertNull(DB::table('about_page')->value('story_image_path'));
        $this->assertNull(DB::table('about_page')->value('image_path'));
    }

    public function test_admin_authentication_is_required_for_editing_and_saving(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Auth::guard('admin')->logout();
        $this->get(route('admin.settings.about'))->assertRedirect(route('admin.login'));

        $this->expectException(AuthenticationException::class);
        app(AboutPageService::class)->save([]);
    }
}
