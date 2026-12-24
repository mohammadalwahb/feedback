<?php

namespace App\Http\Requests\Admin;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;

class DeleteStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $student = $this->route('student');

        return $student instanceof Student
            && ($this->user()?->can('delete', $student) ?? false);
    }

    public function rules(): array
    {
        return [
            'confirm_feedback' => ['nullable', 'boolean'],
        ];
    }
}
