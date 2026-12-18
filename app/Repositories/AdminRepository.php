<?php

namespace App\Repositories;

use App\Models\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class AdminRepository
{
    public function createIfMissing(array $attributes): Admin
    {
        return Admin::firstOrCreate(
            ['email' => $attributes['email']],
            ['name' => $attributes['name'], 'password' => $attributes['password']],
        );
    }

    public function update(Admin $admin, array $attributes): void
    {
        $admin->update($attributes);
    }

    public function uniqueEmailRule(Admin $admin): Unique
    {
        return Rule::unique('admins', 'email')->ignore($admin->getKey());
    }
}
