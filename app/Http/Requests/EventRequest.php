<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class EventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'description' => ['required'],
            'due_date' => ['required', 'date'],
            'user_id' => ['required', 'exists:users'],
            'tag_id' => ['nullable', 'exists:tags'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
