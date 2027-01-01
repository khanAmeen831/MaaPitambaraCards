<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $validator = Validator::make([
            'name' => 'Rose Mary',
            'email' => 'rosemary@gmail.com',
            'password' => config('school.seed.password'),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            throw new RuntimeException('Set SCHOOL_SEED_PASSWORD to at least 8 characters before seeding.');
        }

        $school = $validator->validated();
        School::firstOrCreate(
            ['email' => $school['email']],
            [
                'name' => $school['name'],
                'password' => $school['password'],
                'is_active' => true,
            ],
        );
    }
}
