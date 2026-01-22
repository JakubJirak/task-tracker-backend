<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class EventIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'event_type' => ['nullable', 'in:school,reminder'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
