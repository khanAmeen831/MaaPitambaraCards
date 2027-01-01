<?php

namespace App\Services;

use App\Models\School;
use App\Models\Student;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class SchoolStudentService
{
    public function create(
        School $school,
        string $name,
        string $fatherName,
        string $dateOfBirth,
        string $mobileNumber,
        string $address,
        UploadedFile $studentPhoto,
    ): Student {
        $photoPath = $studentPhoto->store('student-photos', 'local');

        if ($photoPath === false) {
            throw new RuntimeException('Unable to store the student photo.');
        }

        try {
            return DB::transaction(fn (): Student => $school->students()->create([
                'name' => $name,
                'father_name' => $fatherName,
                'date_of_birth' => $dateOfBirth,
                'mobile_number' => $mobileNumber,
                'address' => $address,
                'student_photo_path' => $photoPath,
            ]));
        } catch (Throwable $exception) {
            if (! Storage::disk('local')->delete($photoPath)) {
                Log::error('Failed to clean up a student photo after saving failed.', ['path' => $photoPath]);
            }

            throw $exception;
        }
    }
}
