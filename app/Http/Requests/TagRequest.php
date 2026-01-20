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
            'tags_type' => ['required', 'in:school,reminder,project,task'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();
        if ($user === null) {
            return;
        }

        $this->merge([
            'user_id' => $this->user()->id,
        ]);
    }
}
