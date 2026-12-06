<?php

namespace App\Services;

use App\Models\FeedbackResponseDraft;
use App\Models\FeedbackSubmission;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FeedbackMaintenanceService
{
    public function __construct(
        protected AuditLogger $auditLogger
    ) {}

    public function totalSubmissions(): int
    {
        return (int) FeedbackSubmission::query()->count();
    }

    public function totalDrafts(): int
    {
        return (int) FeedbackResponseDraft::query()->count();
    }

    public function totalStudents(): int
    {
        return (int) Student::query()->count();
    }

    /**
     * Permanently delete every feedback submission (and cascaded answers) plus drafts.
     * Staff / subject rows, forms, colleges, and students are left untouched.
     */
    public function deleteAllSubmissions(User $admin): int
    {
        return (int) DB::transaction(function () use ($admin) {
            FeedbackResponseDraft::query()->delete();

            $deleted = FeedbackSubmission::query()->delete();

            $this->auditLogger->log($admin, 'feedback.submissions_deleted_all', null, [
                'deleted_submissions' => $deleted,
            ]);

            return $deleted;
        });
    }
}
