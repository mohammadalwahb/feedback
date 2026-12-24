<?php

namespace App\Http\Requests\Admin;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;

class StudentIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Student::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'confirm_delete' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function confirmDeleteId(): ?int
    {
        $id = $this->validated('confirm_delete');

        return $id !== null ? (int) $id : null;
    }
}
