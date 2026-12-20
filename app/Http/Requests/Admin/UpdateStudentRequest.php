<?php

namespace App\Http\Requests\Admin;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $student = $this->route('student');

        return $student instanceof Student
            && ($this->user()?->can('update', $student) ?? false);
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    public function rules(): array
    {
        $student = $this->route('student');
        $studentId = $student instanceof Student ? $student->id : null;

        return [
            'email' => [
                'required',
                'email',
                'regex:/^[^@\s]+@stud\.uoz\.edu\.krd$/i',
                Rule::unique('students', 'email')->ignore($studentId)->whereNull('deleted_at'),
            ],
            'english_name' => ['required', 'string', 'max:255'],
            'kurdish_name' => ['nullable', 'string', 'max:255'],
            'arabic_name' => ['nullable', 'string', 'max:255'],
            'college_id' => ['required', 'exists:colleges,id'],
            'department_id' => [
                'required',
                Rule::exists('departments', 'id')->where('college_id', (int) $this->input('college_id')),
            ],
            'semester_id' => ['required', 'exists:semesters,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('email')) {
                return;
            }

            $student = $this->route('student');
            if (! $student instanceof Student) {
                return;
            }

            $emailTakenByTrashed = Student::onlyTrashed()
                ->whereRaw('LOWER(email) = ?', [strtolower((string) $this->input('email'))])
                ->where('id', '!=', $student->id)
                ->exists();

            if ($emailTakenByTrashed) {
                $validator->errors()->add('email', __('admin.student_email_taken_by_trashed'));
            }
        });
    }
}
