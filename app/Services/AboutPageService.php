<?php

namespace App\Services;

use App\Repositories\AboutPageRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class AboutPageService
{
    public function edit(): array
    {
        $this->authorize();
        $page = app(AboutPageRepository::class)->get();

        return [
            'content' => $page->content,
            'story_image_path' => $page->story_image_path,
            'image_path' => $page->image_path,
        ];
    }

    public function save(array $input): array
    {
        $this->authorize();
        $data = Validator::make($input, [
            'content' => ['required', 'array:story_label,story_heading,story_description,stats,mission_heading,mission_description,highlights,image_alt,image_caption'],
            'content.story_label' => ['required', 'string', 'max:100'],
            'content.story_heading' => ['required', 'string', 'max:255'],
            'content.story_description' => ['required', 'string', 'max:2000'],
            'content.stats' => ['required', 'array', 'size:4', 'list'],
            'content.stats.*' => ['required', 'array:value,label'],
            'content.stats.*.value' => ['required', 'string', 'max:50'],
            'content.stats.*.label' => ['required', 'string', 'max:100'],
            'content.mission_heading' => ['required', 'string', 'max:255'],
            'content.mission_description' => ['required', 'string', 'max:2000'],
            'content.highlights' => ['required', 'array', 'size:3', 'list'],
            'content.highlights.*' => ['required', 'string', 'max:255'],
            'content.image_alt' => ['required', 'string', 'max:255'],
            'content.image_caption' => ['required', 'string', 'max:1000'],
            'storyImage' => ['nullable', 'image', 'max:5120'],
            'image' => ['nullable', 'image', 'max:5120'],
        ])->validate();

        $newStoryImage = null;
        if (isset($data['storyImage'])) {
            $newStoryImage = $data['storyImage']->storePublicly('about/story', 'public');
            if ($newStoryImage === false) {
                throw new RuntimeException('Unable to store the About story image.');
            }
        }

        $newImage = null;
        if (isset($data['image'])) {
            $newImage = $data['image']->storePublicly('about', 'public');
            if ($newImage === false) {
                if ($newStoryImage !== null && ! Storage::disk('public')->delete($newStoryImage)) {
                    Log::error('Failed to clean up About story image after image storage failed.', ['path' => $newStoryImage]);
                }

                throw new RuntimeException('Unable to store the About image.');
            }
        }

        try {
            $oldImages = DB::transaction(function () use ($data, $newStoryImage, $newImage): array {
                $page = DB::table('about_page')->where('id', 1)->lockForUpdate()->firstOrFail();
                app(AboutPageRepository::class)->update(
                    $data['content'],
                    $newStoryImage ?? $page->story_image_path,
                    $newImage ?? $page->image_path,
                );

                return [
                    'story' => $newStoryImage !== null ? $page->story_image_path : null,
                    'mission' => $newImage !== null ? $page->image_path : null,
                ];
            });
        } catch (Throwable $exception) {
            if ($newStoryImage !== null && ! Storage::disk('public')->delete($newStoryImage)) {
                Log::error('Failed to clean up About story image after a database error.', ['path' => $newStoryImage]);
            }

            if ($newImage !== null && ! Storage::disk('public')->delete($newImage)) {
                Log::error('Failed to clean up About image after a database error.', ['path' => $newImage]);
            }

            throw $exception;
        }

        $failedCleanup = false;
        foreach ($oldImages as $type => $oldImage) {
            if ($oldImage !== null && ! Storage::disk('public')->delete($oldImage)) {
                Log::error("Failed to remove replaced About {$type} image.", ['path' => $oldImage]);
                $failedCleanup = true;
            }
        }

        if ($failedCleanup) {
            return ['message' => 'About page saved, but the previous image could not be removed.', 'warning' => true];
        }

        return ['message' => 'About page updated.', 'warning' => false];
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
