<?php

namespace App\Livewire\School;

use App\Models\School;
use App\Services\SchoolAuthService;
use App\Services\SchoolStudentService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.school')]
class Dashboard extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $name = '';

    public string $fatherName = '';

    public string $dateOfBirth = '';

    public string $mobileNumber = '';

    public string $address = '';

    public ?UploadedFile $studentPhoto = null;

    public string $notice = '';

    public function logout(SchoolAuthService $service): void
    {
        $result = $service->logout();
        $this->redirect($result['redirect']);
    }

    public function addStudent(SchoolStudentService $service): void
    {
        $student = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'fatherName' => ['required', 'string', 'max:255'],
            'dateOfBirth' => ['required', 'date', 'before_or_equal:today'],
            'mobileNumber' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:2000'],
            'studentPhoto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $service->create(
            $this->authenticatedSchool(),
            $student['name'],
            $student['fatherName'],
            $student['dateOfBirth'],
            $student['mobileNumber'],
            $student['address'],
            $student['studentPhoto'],
        );

        $this->reset('name', 'fatherName', 'dateOfBirth', 'mobileNumber', 'address', 'studentPhoto');
        $this->resetPage();
        $this->notice = 'Student details saved.';
    }

    public function render(): View
    {
        $school = $this->authenticatedSchool();

        return view('livewire.school.dashboard', [
            'school' => $school,
            'students' => $school->students()->latest()->paginate(10),
        ]);
    }

    private function authenticatedSchool(): School
    {
        $school = Auth::guard('school')->user();

        if (! $school instanceof School) {
            throw new AuthenticationException('Unauthenticated.', ['school'], route('school.login'));
        }

        return $school;
    }
}
