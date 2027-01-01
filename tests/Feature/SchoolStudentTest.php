<?php

namespace Tests\Feature;

use App\Livewire\School\Dashboard;
use App\Models\School;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SchoolStudentTest extends TestCase
{
    use RefreshDatabase;

    private function image(string $name = 'student.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=',
            true,
        ));
    }

    public function test_school_can_add_a_student_with_a_private_camera_photo_scoped_to_its_account(): void
    {
        Storage::fake('local');
        $school = School::factory()->create();
        $otherSchool = School::factory()->create();
        $otherSchool->students()->create([
            'name' => 'Other School Student',
            'father_name' => 'Other Parent',
            'date_of_birth' => '2012-02-03',
            'mobile_number' => '+1 555 555 0100',
            'address' => 'Other school address',
            'student_photo_path' => 'student-photos/other-student.jpg',
        ]);
        $this->actingAs($school, 'school');

        Livewire::test(Dashboard::class)
            ->assertSee('capture="environment"', false)
            ->set('name', 'Student One')
            ->set('fatherName', 'Parent One')
            ->set('dateOfBirth', '2012-04-05')
            ->set('mobileNumber', '+91 98765 43210')
            ->set('address', '1 Example Road')
            ->set('studentPhoto', $this->image())
            ->call('addStudent')
            ->assertHasNoErrors()
            ->assertSee('Student details saved.')
            ->assertSee('Student One')
            ->assertDontSee('Other School Student');

        $student = Student::where('name', 'Student One')->firstOrFail();
        $this->assertSame($school->id, $student->school_id);
        $this->assertSame('Parent One', $student->father_name);
        $this->assertSame('2012-04-05', $student->date_of_birth->toDateString());
        $this->assertSame('+91 98765 43210', $student->mobile_number);
        $this->assertSame('1 Example Road', $student->address);
        Storage::disk('local')->assertExists($student->student_photo_path);
    }

    public function test_school_dashboard_displays_saved_student_photo(): void
    {
        Storage::fake('local');
        $school = School::factory()->create();
        $student = Student::factory()->for($school)->create();
        Storage::disk('local')->put($student->student_photo_path, $this->image()->getContent());
        $this->actingAs($school, 'school');

        Livewire::test(Dashboard::class)
            ->assertSee(
                '<img src="'.route('school.students.photo', $student).'" alt="Student photo of '.$student->name.'"',
                false,
            );
    }

    public function test_school_can_view_its_student_photo(): void
    {
        Storage::fake('local');
        $school = School::factory()->create();
        $student = Student::factory()->for($school)->create();
        Storage::disk('local')->put($student->student_photo_path, $this->image()->getContent());
        $this->actingAs($school, 'school');

        $response = $this->get(route('school.students.photo', $student));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_school_cannot_view_another_schools_student_photo(): void
    {
        Storage::fake('local');
        $otherSchoolStudent = Student::factory()->create();
        Storage::disk('local')->put($otherSchoolStudent->student_photo_path, $this->image()->getContent());
        $this->actingAs(School::factory()->create(), 'school');

        $this->get(route('school.students.photo', $otherSchoolStudent))->assertNotFound();
    }

    public function test_student_photo_requires_school_authentication(): void
    {
        $student = Student::factory()->create();

        $this->get(route('school.students.photo', $student))
            ->assertRedirect(route('school.login'));
    }

    public function test_students_are_paginated_and_school_can_navigate_to_the_next_page(): void
    {
        $school = School::factory()->create();

        foreach (range(1, 12) as $studentNumber) {
            Student::factory()->for($school)->create([
                'name' => "Student {$studentNumber}",
                'created_at' => now()->subSeconds(12 - $studentNumber),
            ]);
        }

        $this->actingAs($school, 'school');

        Livewire::test(Dashboard::class)
            ->assertSee('Student 12')
            ->assertDontSee('Student 2')
            ->call('nextPage')
            ->assertSee('Student 2')
            ->assertSee('Student 1')
            ->assertDontSee('Student 12');
    }

    public function test_school_cannot_add_a_student_with_a_non_image_photo(): void
    {
        Storage::fake('local');
        $this->actingAs(School::factory()->create(), 'school');

        Livewire::test(Dashboard::class)
            ->set('name', 'Student One')
            ->set('fatherName', 'Parent One')
            ->set('dateOfBirth', '2012-04-05')
            ->set('mobileNumber', '1234567890')
            ->set('address', '1 Example Road')
            ->set('studentPhoto', UploadedFile::fake()->create('student.txt', 1, 'text/plain'))
            ->call('addStudent')
            ->assertHasErrors(['studentPhoto'])
            ->assertSee('Student photo');

        $this->assertDatabaseCount('students', 0);
    }

    public function test_school_cannot_add_a_student_with_a_future_date_of_birth(): void
    {
        Storage::fake('local');
        $this->actingAs(School::factory()->create(), 'school');

        Livewire::test(Dashboard::class)
            ->set('name', 'Student One')
            ->set('fatherName', 'Parent One')
            ->set('dateOfBirth', now()->addDay()->toDateString())
            ->set('mobileNumber', '1234567890')
            ->set('address', '1 Example Road')
            ->set('studentPhoto', $this->image())
            ->call('addStudent')
            ->assertHasErrors(['dateOfBirth']);

        $this->assertDatabaseCount('students', 0);
    }
}
