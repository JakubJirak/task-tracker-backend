<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_completed' => ['boolean'],
            'tag_id' => ['nullable', Rule::exists('tags', 'id')->where('user_id', $this->user()?->id)],
            'parent_id' => ['nullable', 'integer', Rule::exists('projects', 'id')->where('user_id', $this->user()?->id)],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'user_id' => $this->user()->id,
        ]);
    }
}
