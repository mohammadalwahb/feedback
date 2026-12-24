<?php

namespace App\Services;

use App\Models\FeedbackResponseDraft;
use App\Models\FeedbackSubmission;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentAdminService
{
    public function __construct(
        protected AuditLogger $auditLogger
    ) {}

    /**
     * Create a student, or restore and update a previously soft-deleted row with the same email.
     *
     * @return array{0: Student, 1: bool} Student and whether a trashed record was restored
     */
    public function createOrRestore(array $data, User $admin): array
    {
        return DB::transaction(function () use ($data, $admin) {
            $email = strtolower((string) $data['email']);
            $data['email'] = $email;

            $existing = Student::withTrashed()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->first();

            if ($existing && ! $existing->trashed()) {
                throw ValidationException::withMessages([
                    'email' => [__('validation.unique', ['attribute' => 'email'])],
                ]);
            }

            if ($existing && $existing->trashed()) {
                $existing->restore();
                $existing->fill($data);
                $existing->save();
                $this->auditLogger->log($admin, 'student.restored', $existing, [
                    'source' => 'create_form',
                ]);

                return [$existing, true];
            }

            $student = Student::query()->create($data);
            $this->auditLogger->log($admin, 'student.created', $student);

            return [$student, false];
        });
    }

    public function update(Student $student, array $data, User $admin): Student
    {
        $data['email'] = strtolower((string) $data['email']);
        $student->update($data);
        $this->auditLogger->log($admin, 'student.updated', $student);

        return $student;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Student>
     */
    public function listForAdmin()
    {
        return Student::query()
            ->with(['college', 'department', 'semester', 'feedbackSubmissions:id,student_id,submitted_at'])
            ->withCount('feedbackSubmissions')
            ->orderBy('email')
            ->get()
            ->each(function (Student $student) {
                $student->setAttribute('unique_submission_dates', $this->uniqueSubmissionDates($student));
            });
    }

    /**
     * @return array{student: Student, message: string}|null
     */
    public function pendingDeleteConfirmation(?int $studentId): ?array
    {
        if ($studentId === null || $studentId < 1) {
            return null;
        }

        $student = Student::query()->find($studentId);
        if (! $student) {
            return null;
        }

        $count = $this->submissionCount($student);
        $dates = $this->uniqueSubmissionDates($student);
        $message = $count > 0
            ? __('admin.student_has_feedback_confirm', [
                'count' => $count,
                'dates' => implode(', ', $dates),
            ])
            : __('admin.student_delete_confirm');

        return [
            'student' => $student,
            'message' => $message,
        ];
    }

    public function submissionCount(Student $student): int
    {
        return (int) $student->feedbackSubmissions()->count();
    }

    /**
     * @return list<string>
     */
    public function uniqueSubmissionDates(Student $student): array
    {
        $submissions = $student->relationLoaded('feedbackSubmissions')
            ? $student->feedbackSubmissions
            : $student->feedbackSubmissions()->get(['submitted_at']);

        return $submissions
            ->pluck('submitted_at')
            ->filter()
            ->map(fn ($submittedAt) => $submittedAt->timezone(config('app.timezone'))->toDateString())
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * Permanently delete a student. Feedback drafts and submissions are removed
     * first because submissions restrict student deletion.
     */
    public function delete(Student $student, User $admin): void
    {
        DB::transaction(function () use ($student, $admin) {
            $submissionCount = $this->submissionCount($student);
            $submissionDates = $this->uniqueSubmissionDates($student);

            FeedbackResponseDraft::query()->where('student_id', $student->id)->delete();
            FeedbackSubmission::query()->where('student_id', $student->id)->delete();

            $student->forceDelete();
            $this->auditLogger->log($admin, 'student.deleted', $student, [
                'permanent' => true,
                'deleted_submissions' => $submissionCount,
                'submission_dates' => $submissionDates,
            ]);
        });
    }
}
