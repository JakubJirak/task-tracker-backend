<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ProjectTaskRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'description' => ['nullable'],
            'is_completed' => ['boolean'],
            'completed_at' => ['nullable', 'date'],
            'project_id' => ['required', Rule::exists('projects', 'id')->where('user_id', $this->user()?->id)],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
