<?php

namespace App\Services;

use App\Repositories\DisclaimerPageRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DisclaimerPageService
{
    public function edit(): string
    {
        $this->authorize();

        return app(DisclaimerPageRepository::class)->get();
    }

    public function save(array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'content' => ['required', 'string', 'max:30000'],
        ])->validate();

        $repository = app(DisclaimerPageRepository::class);
        $repository->get();
        $repository->update(app(LegalContentSanitizer::class)->sanitize($data['content']));
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
