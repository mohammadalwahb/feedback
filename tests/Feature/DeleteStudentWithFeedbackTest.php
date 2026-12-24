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

    public function test_students_page_shows_unique_feedback_submission_dates(): void
    {
        [$admin] = $this->seedStudent(withSubmission: true, extraSameDaySubmission: true, extraOtherDaySubmission: true);

        $student = Student::query()->where('email', 'delete.student@stud.uoz.edu.krd')->firstOrFail();
        $page = $this->actingAs($admin)->get(route('admin.students.index', [
            'confirm_delete' => $student->id,
        ]));

        $page->assertOk();
        $page->assertSee(__('admin.confirm_deletion'), false);
        $page->assertSee('admin-btn-danger', false);
        $page->assertSee('admin-btn-secondary', false);
        $page->assertSee('confirmed', false);
        $page->assertSee('2026-04-10', false);
        $page->assertSee('2026-04-12', false);
        $page->assertSee('delete.student@stud.uoz.edu.krd', false);
        $this->assertSame(1, substr_count($page->getContent(), '2026-04-10'));
    }

    public function test_deleting_student_without_feedback_requires_confirmation(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: false);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student));

        $response->assertRedirect(route('admin.students.index', ['confirm_delete' => $student->id]));
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
        ]);

        $confirmPage = $this->actingAs($admin)->get(route('admin.students.index', [
            'confirm_delete' => $student->id,
        ]));
        $confirmPage->assertOk();
        $confirmPage->assertSee(__('admin.confirm_deletion'), false);
        $confirmPage->assertSee(__('admin.student_delete_confirm'), false);
    }

    public function test_confirmed_delete_permanently_removes_student_without_feedback(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: false);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student), [
            'confirmed' => 1,
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    public function test_deleting_student_with_feedback_requires_confirmation(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: true);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student));

        $response->assertRedirect(route('admin.students.index', ['confirm_delete' => $student->id]));
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'deleted_at' => null,
        ]);
        $this->assertSame(1, FeedbackSubmission::query()->where('student_id', $student->id)->count());

        $confirmPage = $this->actingAs($admin)->get(route('admin.students.index', [
            'confirm_delete' => $student->id,
        ]));
        $confirmPage->assertOk();
        $confirmPage->assertSee(__('admin.confirm_deletion'), false);
        $confirmPage->assertSee('2026-04-10', false);
    }

    public function test_confirmed_delete_permanently_removes_student_and_feedback(): void
    {
        [$admin, $student] = $this->seedStudent(withSubmission: true);

        $response = $this->actingAs($admin)->delete(route('admin.students.destroy', $student), [
            'confirmed' => 1,
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
        $this->assertSame(0, FeedbackSubmission::query()->where('student_id', $student->id)->count());
    }

    /**
     * @return array{0: User, 1: Student}
     */
    protected function seedStudent(
        bool $withSubmission,
        bool $extraSameDaySubmission = false,
        bool $extraOtherDaySubmission = false,
    ): array {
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
            $form = FeedbackForm::query()->create([
                'title_en' => 'Evaluation',
                'status' => 'active',
            ]);
            $version = FeedbackFormVersion::query()->create([
                'feedback_form_id' => $form->id,
                'version_number' => 1,
                'accepts_submissions' => true,
            ]);

            $this->createSubmission($student, $college->id, $department->id, $semester->id, $version->id, 'T200', 'Networks', '2026-04-10 09:15:00');

            if ($extraSameDaySubmission) {
                $this->createSubmission($student, $college->id, $department->id, $semester->id, $version->id, 'T201', 'Databases', '2026-04-10 16:40:00');
            }

            if ($extraOtherDaySubmission) {
                $this->createSubmission($student, $college->id, $department->id, $semester->id, $version->id, 'T202', 'Security', '2026-04-12 11:00:00');
            }
        }

        return [$admin, $student];
    }

    protected function createSubmission(
        Student $student,
        int $collegeId,
        int $departmentId,
        int $semesterId,
        int $versionId,
        string $employeeId,
        string $subject,
        string $submittedAt,
    ): void {
        $staff = StaffSubject::query()->create([
            'staff_employee_id' => $employeeId,
            'instructor_name' => 'Instructor',
            'subject_name' => $subject,
            'college_id' => $collegeId,
            'department_id' => $departmentId,
            'semester_id' => $semesterId,
        ]);

        FeedbackSubmission::query()->create([
            'student_id' => $student->id,
            'staff_subject_id' => $staff->id,
            'feedback_form_version_id' => $versionId,
            'submitted_at' => $submittedAt,
        ]);
    }
}
