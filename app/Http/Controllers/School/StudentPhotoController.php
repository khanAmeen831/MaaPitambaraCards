<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudentPhotoController extends Controller
{
    public function __invoke(Student $student): BinaryFileResponse
    {
        $school = Auth::guard('school')->user();

        abort_unless($school instanceof School && $student->school_id === $school->getKey(), 404);

        $disk = Storage::disk('local');
        $photoPath = $student->student_photo_path;
        $mimeType = $disk->mimeType($photoPath);

        abort_unless(
            $disk->exists($photoPath) && in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true),
            404,
        );

        $response = response()->file($disk->path($photoPath), [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');

        return $response;
    }
}
