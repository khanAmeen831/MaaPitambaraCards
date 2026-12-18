<?php

namespace App\Services;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthService
{
    public function login(array $input): array
    {
        $credentials = Validator::make($input, [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ])->validate();

        $key = 'admin-login:'.Str::transliterate(Str::lower($credentials['email']).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in '.RateLimiter::availableIn($key).' seconds.',
            ]);
        }

        if (! Auth::guard('admin')->attempt($credentials)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

        RateLimiter::clear($key);
        session()->regenerate();

        return ['redirect' => route('admin.dashboard')];
    }

    public function logout(): array
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }

        Auth::guard('admin')->logout();
        session()->regenerate(true);
        session()->regenerateToken();

        return ['redirect' => route('admin.login')];
    }
}
