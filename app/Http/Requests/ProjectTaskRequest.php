<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ProjectTaskRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'description' => ['nullable'],
            'is_completed' => ['boolean'],
            'completed_at' => ['nullable', 'date'],
            'project_id' => ['required', 'exists:projects,id'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
