<?php

namespace Database\Seeders;

use App\Repositories\AdminRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(AdminRepository $admins): void
    {
        $validator = Validator::make([
            'name' => 'super admin',
            'email' => 'admin@gmail.com',
            'password' => config('admin.seed.password'),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            throw new RuntimeException('Set ADMIN_PASSWORD to at least 8 characters before seeding.');
        }

        $admins->createIfMissing($validator->validated());
    }
}
