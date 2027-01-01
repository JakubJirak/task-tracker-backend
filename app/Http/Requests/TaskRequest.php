<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class TaskRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'description' => ['nullable'],
            'is_completed' => ['boolean'],
            'due_date' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
            'tag_id' => ['nullable', Rule::exists('tags', 'id')->where('user_id', $this->user()?->id)],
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
