<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'description' => ['nullable'],
            'is_completed' => ['boolean'],
            'completed_at' => ['nullable', 'date'],
            'user_id' => ['required', 'exists:users'],
            'tag_id' => ['nullable', 'exists:tags'],
            'parent_id' => ['nullable', 'integer'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
