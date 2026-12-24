<?php

namespace Tests\Feature;

use App\Enums\FeedbackQuestionType;
use App\Enums\UserRole;
use App\Models\College;
use App\Models\Department;
use App\Models\FeedbackAnswer;
use App\Models\FeedbackForm;
use App\Models\FeedbackFormVersion;
use App\Models\FeedbackQuestion;
use App\Models\FeedbackSubmission;
use App\Models\Semester;
use App\Models\StaffSubject;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DownloadAllResponsesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_all_responses_as_csv(): void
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
            'email' => 'export.student@stud.uoz.edu.krd',
            'english_name' => 'Export Student',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);
        $staff = StaffSubject::query()->create([
            'staff_employee_id' => 'T300',
            'instructor_name' => 'Export Instructor',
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
        $question = FeedbackQuestion::query()->create([
            'feedback_form_version_id' => $version->id,
            'type' => FeedbackQuestionType::Likert5,
            'label_en' => 'Teaching quality',
            'is_required' => true,
            'sort_order' => 1,
        ]);
        $submission = FeedbackSubmission::query()->create([
            'student_id' => $student->id,
            'staff_subject_id' => $staff->id,
            'feedback_form_version_id' => $version->id,
            'submitted_at' => '2026-12-20 10:15:00',
        ]);
        FeedbackAnswer::query()->create([
            'feedback_submission_id' => $submission->id,
            'feedback_question_id' => $question->id,
            'value' => ['v' => 5],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.responses.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('all-feedback-responses-', (string) $response->headers->get('content-disposition'));
        $this->assertStringContainsString('.csv', (string) $response->headers->get('content-disposition'));

        $csv = $response->streamedContent();
        $this->assertStringContainsString('Export Instructor', $csv);
        $this->assertStringContainsString('Algorithms', $csv);
        $this->assertStringContainsString('Teaching quality', $csv);
        $this->assertStringContainsString('5', $csv);
    }
}
