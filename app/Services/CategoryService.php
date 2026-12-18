<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    public function listing(?int $editingId = null, string $search = ''): array
    {
        $this->authorize();
        $categories = app(CategoryRepository::class);

        return [
            'categories' => $categories->paginate(trim($search)),
            'parents' => $categories->availableParents($editingId),
        ];
    }

    public function edit(int $id): array
    {
        $this->authorize();
        $category = app(CategoryRepository::class)->findOrFail($id);

        return [
            'name' => $category->name,
            'parent_id' => $category->parent_id === null ? '' : (string) $category->parent_id,
            'is_active' => $category->is_active,
        ];
    }

    public function save(?int $id, array $input): array
    {
        $this->authorize();
        $input['name'] = trim($input['name'] ?? '');
        $input['parent_id'] = ($input['parent_id'] ?? '') === '' ? null : $input['parent_id'];
        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ])->validate();

        $categories = app(CategoryRepository::class);

        return $categories->transaction(function () use ($categories, $id, $data): array {
            $category = $id === null ? null : $categories->findOrFail($id, true);

            if ($data['parent_id'] !== null) {
                $parent = $categories->findParentForUpdate((int) $data['parent_id']);
                $keepingDeletedParent = $category && $category->parent_id === (int) $data['parent_id'];

                if (! $parent || $parent->parent_id !== null || $parent->id === $id || ($parent->trashed() && ! $keepingDeletedParent)) {
                    throw ValidationException::withMessages(['parent_id' => 'Choose an available parent category.']);
                }

                if ($category && $categories->hasChildren($category->id)) {
                    throw ValidationException::withMessages(['parent_id' => 'A category with subcategories cannot become a subcategory.']);
                }
            }

            if ($category) {
                $categories->update($category, $data);
            } else {
                $categories->create($data);
            }

            return ['message' => $category ? 'Category updated.' : 'Category created.'];
        });
    }

    public function toggle(int $id): array
    {
        $this->authorize();
        $categories = app(CategoryRepository::class);

        return $categories->transaction(function () use ($categories, $id): array {
            $category = $categories->findOrFail($id, true);
            $categories->update($category, ['is_active' => ! $category->is_active]);

            return [
                'message' => $category->is_active ? 'Category activated.' : 'Category deactivated.',
                'is_active' => $category->is_active,
            ];
        });
    }

    public function delete(int $id): array
    {
        $this->authorize();
        $categories = app(CategoryRepository::class);
        $categories->delete($categories->findOrFail($id));

        return ['message' => 'Category deleted. Its subcategories were kept.'];
    }

    private function authorize(): array
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }

        return [];
    }
}
