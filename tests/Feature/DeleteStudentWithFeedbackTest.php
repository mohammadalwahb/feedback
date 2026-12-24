<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\College;
use App\Models\Department;
use App\Models\FeedbackForm;
use App\Models\FeedbackFormVersion;
use App\Models\FeedbackSubmission;
use App\Models\Semester;
use App\Models\StaffSubject;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteStudentWithFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_page_asks_before_deleting_a_student_with_feedback(): void
    {
        [$admin] = $this->seedStudent(withSubmission: true);

        $page = $this->actingAs($admin)->get(route('admin.students.index'));

        $page->assertOk();
        $page->assertSee('confirmStudentDelete', false);
        $page->assertSee('confirm_feedback', false);
        $page->assertSee(__('admin.student_has_feedback_prompt'), false);
    }

    public function test_deleting_student_without_feedback_succeeds(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: false);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student));

        $response->assertRedirect(route('admin.students.index'));
        $this->assertSoftDeleted($student);
    }

    public function test_deleting_student_with_feedback_requires_confirmation(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: true);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student));

        $response->assertRedirect(route('admin.students.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'deleted_at' => null,
        ]);
        $this->assertSame(1, FeedbackSubmission::query()->where('student_id', $student->id)->count());
    }

    public function test_confirmed_delete_removes_student_feedback_and_avoids_constraint_error(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: true);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student), [
            'confirm_feedback' => 1,
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $this->assertSoftDeleted($student);
        $this->assertSame(0, FeedbackSubmission::query()->where('student_id', $student->id)->count());
    }

    /**
     * @return array{0: User, 1: Student}
     */
    protected function seedStudent(bool $withSubmission): array
    {
        $admin = User::factory()->create([
            'email' => 'admin@uoz.edu.krd',
            'role' => UserRole::Admin,
        ]);
        $college = College::query()->create([
            'name_en' => 'Engineering',
            'name_ku' => 'Engineering',
            'name_ar' => 'Engineering',
        ]);
        $department = Department::query()->create([
            'college_id' => $college->id,
            'name_en' => 'Computer Science',
            'name_ku' => 'Computer Science',
            'name_ar' => 'Computer Science',
        ]);
        $semester = Semester::query()->create([
            'name_en' => '2026',
            'name_ku' => '2026',
            'name_ar' => '2026',
        ]);
        $student = Student::query()->create([
            'email' => 'delete.student@stud.uoz.edu.krd',
            'english_name' => 'Delete Student',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);

        if ($withSubmission) {
            $staff = StaffSubject::query()->create([
                'staff_employee_id' => 'T200',
                'instructor_name' => 'Instructor',
                'subject_name' => 'Networks',
                'college_id' => $college->id,
                'department_id' => $department->id,
                'semester_id' => $semester->id,
            ]);
            $form = FeedbackForm::query()->create([
                'title_en' => 'Evaluation',
                'status' => 'active',
            ]);
            $version = FeedbackFormVersion::query()->create([
                'feedback_form_id' => $form->id,
                'version_number' => 1,
                'accepts_submissions' => true,
            ]);
            FeedbackSubmission::query()->create([
                'student_id' => $student->id,
                'staff_subject_id' => $staff->id,
                'feedback_form_version_id' => $version->id,
                'submitted_at' => now(),
            ]);
        }

        return [$admin, $student];
    }
}
