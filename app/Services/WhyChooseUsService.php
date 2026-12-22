<?php

namespace App\Services;

use App\Repositories\WhyChooseUsRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use stdClass;

class WhyChooseUsService
{
    public function listing(): array
    {
        $this->authorize();

        return ['cards' => app(WhyChooseUsRepository::class)->paginate()];
    }

    public function section(): stdClass
    {
        $this->authorize();

        return app(WhyChooseUsRepository::class)->section();
    }

    public function card(int $id): stdClass
    {
        $this->authorize();

        return app(WhyChooseUsRepository::class)->card($id);
    }

    public function saveSection(array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'sectionLabel' => ['required', 'string', 'max:100'],
            'sectionHeading' => ['required', 'string', 'max:255'],
        ])->validate();
        app(WhyChooseUsRepository::class)->saveSection(['label' => $data['sectionLabel'], 'heading' => $data['sectionHeading']]);
    }

    public function saveCard(?int $id, array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'emoji' => ['required', 'string', 'max:32'],
            'heading' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
        ])->validate();
        app(WhyChooseUsRepository::class)->saveCard($id, $data);
    }

    public function deleteCard(int $id): void
    {
        $this->authorize();
        app(WhyChooseUsRepository::class)->deleteCard($id);
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
