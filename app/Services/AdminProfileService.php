<?php

namespace App\Services;

use App\Repositories\AdminRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AdminProfileService
{
    public function profile(): array
    {
        $admin = $this->authenticatedAdmin()['admin'];

        return ['name' => $admin->name, 'email' => $admin->email];
    }

    public function updateProfile(array $input): array
    {
        $admin = $this->authenticatedAdmin()['admin'];
        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', app(AdminRepository::class)->uniqueEmailRule($admin)],
        ])->validate();

        app(AdminRepository::class)->update($admin, $data);

        return ['message' => 'Your profile has been updated.'];
    }

    public function changePassword(array $input): array
    {
        $admin = $this->authenticatedAdmin()['admin'];
        $data = Validator::make($input, [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ])->validate();

        if (! Hash::check($data['current_password'], $admin->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        app(AdminRepository::class)->update($admin, ['password' => $data['password']]);

        return ['message' => 'Your password has been changed.'];
    }

    private function authenticatedAdmin(): array
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }

        return ['admin' => $admin];
    }
}
