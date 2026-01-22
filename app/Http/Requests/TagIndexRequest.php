<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class TagIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tags_type' => ['nullable', 'in:school,reminder,project,task'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
