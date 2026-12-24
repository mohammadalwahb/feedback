<?php

namespace App\Http\Requests\Admin;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PendingFeedbackStudentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Student::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'college_id' => ['nullable', 'integer', Rule::exists('colleges', 'id')->whereNull('deleted_at')],
            'department_id' => [
                'nullable',
                'integer',
                Rule::exists('departments', 'id')->where(function ($query) {
                    $query->whereNull('deleted_at');
                    if ($this->filled('college_id')) {
                        $query->where('college_id', (int) $this->input('college_id'));
                    }
                }),
            ],
            'semester_id' => ['nullable', 'integer', Rule::exists('semesters', 'id')->whereNull('deleted_at')],
            'form_version_id' => ['nullable', 'integer', Rule::exists('feedback_form_versions', 'id')->whereNull('deleted_at')],
            'q' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array{college_id:?int, department_id:?int, semester_id:?int, form_version_id:?int, q:?string}
     */
    public function filters(): array
    {
        $validated = $this->validated();

        return [
            'college_id' => isset($validated['college_id']) ? (int) $validated['college_id'] : null,
            'department_id' => isset($validated['department_id']) ? (int) $validated['department_id'] : null,
            'semester_id' => isset($validated['semester_id']) ? (int) $validated['semester_id'] : null,
            'form_version_id' => isset($validated['form_version_id']) ? (int) $validated['form_version_id'] : null,
            'q' => isset($validated['q']) && trim((string) $validated['q']) !== '' ? trim((string) $validated['q']) : null,
        ];
    }
}
