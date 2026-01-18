<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class TagRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'color' => ['required'],
            'tags_type' => ['required'],
            'user_id' => ['required', 'exists:users'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
