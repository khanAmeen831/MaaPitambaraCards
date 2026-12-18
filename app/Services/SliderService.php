<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Repositories\SliderRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class SliderService
{
    public function listing(): array
    {
        $this->authorize();

        return [
            'sliders' => app(SliderRepository::class)->paginate(),
            'categories' => app(CategoryRepository::class)->activeMainCategories(),
        ];
    }

    public function show(int $id): array
    {
        $this->authorize();

        return ['slider' => app(SliderRepository::class)->findOrFail($id)];
    }

    public function edit(int $id): array
    {
        $this->authorize();
        $slider = app(SliderRepository::class)->findOrFail($id);

        return [
            'category_id' => (string) $slider->category_id,
            'category_name' => $slider->category->name,
            'label' => $slider->label,
            'heading' => $slider->heading,
            'sub_heading' => $slider->sub_heading,
            'button_text' => $slider->button_text,
            'image_path' => $slider->image_path,
        ];
    }

    public function save(?int $id, array $input): array
    {
        $this->authorize();

        $data = Validator::make($input, [
            'category_id' => ['required', 'integer', 'min:1'],
            'label' => ['required', 'string', 'max:100'],
            'heading' => ['required', 'string', 'max:255'],
            'sub_heading' => ['required', 'string', 'max:1000'],
            'button_text' => ['required', 'string', 'max:100'],
            'image' => [$id === null ? 'required' : 'nullable', 'image', 'max:5120'],
        ])->validate();

        $newImage = null;
        if (isset($data['image'])) {
            $newImage = $data['image']->storePublicly('sliders', 'public');
            if ($newImage === false) {
                throw new RuntimeException('Unable to store the slider image.');
            }
            $data['image_path'] = $newImage;
        }
        unset($data['image']);

        $sliders = app(SliderRepository::class);
        try {
            $result = $sliders->transaction(function () use ($sliders, $id, $data): array {
                $category = app(CategoryRepository::class)->findParentForUpdate((int) $data['category_id']);
                if (! $category || $category->trashed() || ! $category->is_active || $category->parent_id !== null) {
                    throw ValidationException::withMessages(['category_id' => 'Choose an active main category.']);
                }

                if ($id === null) {
                    $sliders->create($data);

                    return ['old_image' => null];
                }

                $slider = $sliders->findOrFail($id, true);
                $oldImage = isset($data['image_path']) ? $slider->image_path : null;
                $sliders->update($slider, $data);

                return ['old_image' => $oldImage];
            });
        } catch (Throwable $exception) {
            if ($newImage !== null && ! Storage::disk('public')->delete($newImage)) {
                Log::error('Failed to clean up slider image after a database error.', ['path' => $newImage]);
            }

            throw $exception;
        }

        if ($result['old_image'] !== null && ! Storage::disk('public')->delete($result['old_image'])) {
            Log::error('Failed to remove replaced slider image.', ['path' => $result['old_image']]);

            return ['message' => 'Slider saved, but the previous image could not be removed.', 'warning' => true];
        }

        return ['message' => $id === null ? 'Slider created.' : 'Slider updated.', 'warning' => false];
    }

    public function delete(int $id): array
    {
        $this->authorize();
        $sliders = app(SliderRepository::class);
        $sliders->delete($sliders->findOrFail($id));

        return ['message' => 'Slider deleted.'];
    }

    private function authorize(): array
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }

        return [];
    }
}
