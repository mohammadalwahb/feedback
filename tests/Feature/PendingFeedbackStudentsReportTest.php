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

class PendingFeedbackStudentsReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_filter_students_without_feedback(): void
    {
        [$admin, $pending, $submitted, $college] = $this->seedStudents();

        $response = $this->actingAs($admin)->get(route('admin.reports.pending-students', [
            'college_id' => $college->id,
        ]));

        $response->assertOk();
        $response->assertSee($pending->email, false);
        $response->assertDontSee($submitted->email, false);
        $response->assertSee(__('fields.department'), false);
    }

    public function test_admin_can_download_students_without_feedback(): void
    {
        [$admin, $pending] = $this->seedStudents();

        $response = $this->actingAs($admin)->get(route('admin.reports.pending-students.export'));

        $response->assertOk();
        $response->assertHeader('content-disposition');
        $this->assertStringContainsString('students-without-feedback.xlsx', (string) $response->headers->get('content-disposition'));
        $this->assertNotSame('', $pending->email);
    }

    /**
     * @return array{0: User, 1: Student, 2: Student, 3: College}
     */
    protected function seedStudents(): array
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

        $pending = Student::query()->create([
            'email' => 'pending.student@stud.uoz.edu.krd',
            'english_name' => 'Pending Student',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);
        $submitted = Student::query()->create([
            'email' => 'submitted.student@stud.uoz.edu.krd',
            'english_name' => 'Submitted Student',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);

        $staff = StaffSubject::query()->create([
            'staff_employee_id' => 'T100',
            'instructor_name' => 'Instructor',
            'subject_name' => 'Algorithms',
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
            'student_id' => $submitted->id,
            'staff_subject_id' => $staff->id,
            'feedback_form_version_id' => $version->id,
            'submitted_at' => now(),
        ]);

        return [$admin, $pending, $submitted, $college];
    }
}
