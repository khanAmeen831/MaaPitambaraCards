<?php

namespace App\Services;

use App\Repositories\TestimonialRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use stdClass;

class TestimonialService
{
    public function listing(): array
    {
        $this->authorize();

        return ['testimonials' => app(TestimonialRepository::class)->paginate()];
    }

    public function section(): stdClass
    {
        $this->authorize();

        return app(TestimonialRepository::class)->section();
    }

    public function find(int $id): stdClass
    {
        $this->authorize();

        return app(TestimonialRepository::class)->find($id);
    }

    public function saveSection(array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'sectionLabel' => ['required', 'string', 'max:100'],
            'sectionHeading' => ['required', 'string', 'max:255'],
            'sectionDescription' => ['nullable', 'string', 'max:1000'],
        ])->validate();
        app(TestimonialRepository::class)->saveSection([
            'label' => $data['sectionLabel'],
            'heading' => $data['sectionHeading'],
            'description' => $data['sectionDescription'] ?? '',
        ]);
    }

    public function save(?int $id, array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'quote' => ['required', 'string', 'max:1000'],
            'client_name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
        ])->validate();
        $data['organization'] = $data['organization'] ?? '';
        app(TestimonialRepository::class)->save($id, $data);
    }

    public function delete(int $id): void
    {
        $this->authorize();
        app(TestimonialRepository::class)->delete($id);
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
