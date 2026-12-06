<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeleteAllFeedbackSubmissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'confirmation' => ['required', 'string', Rule::in(['DELETE RESPONSES'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'confirmation' => __('admin.delete_all_confirmation_field'),
        ];
    }

    public function messages(): array
    {
        return [
            'confirmation.in' => __('admin.delete_all_feedback_confirmation_invalid'),
        ];
    }
}
