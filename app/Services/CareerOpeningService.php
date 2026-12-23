<?php

namespace App\Services;

use App\Models\CareerOpening;
use App\Repositories\CareerOpeningRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CareerOpeningService
{
    public function listing(): array
    {
        $this->authorize();

        return ['openings' => app(CareerOpeningRepository::class)->paginate()];
    }

    public function edit(int $id): CareerOpening
    {
        $this->authorize();

        return app(CareerOpeningRepository::class)->findOrFail($id);
    }

    public function save(?int $id, array $input): array
    {
        $this->authorize();
        foreach (['title', 'label', 'description'] as $field) {
            if (isset($input[$field]) && is_string($input[$field])) {
                $input[$field] = trim($input[$field]);
            }
        }

        $data = Validator::make($input, [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('career_openings', 'title')->ignore($id),
            ],
            'label' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:10000'],
            'is_active' => ['required', 'boolean'],
        ])->validate();

        $repository = app(CareerOpeningRepository::class);
        if ($id === null) {
            $repository->create($data);
        } else {
            $repository->update($repository->findOrFail($id), $data);
        }

        return ['message' => $id === null ? 'Career opening created.' : 'Career opening updated.'];
    }

    public function delete(int $id): array
    {
        $this->authorize();
        $repository = app(CareerOpeningRepository::class);
        $repository->delete($repository->findOrFail($id));

        return ['message' => 'Career opening deleted.'];
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
