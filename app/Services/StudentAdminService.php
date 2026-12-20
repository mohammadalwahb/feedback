<?php

namespace App\Services;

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
}
