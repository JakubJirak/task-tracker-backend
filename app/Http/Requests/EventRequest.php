<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class EventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'nullable', 'string'],
            'event_type' => ['required', 'in:school,reminder'],
            'due_date' => ['required', 'date'],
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
