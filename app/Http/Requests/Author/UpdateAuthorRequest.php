<?php

namespace App\Http\Requests\Authors;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $authorId = $this->route('id') ?? $this->route('author');

        return [
            'name' => 'sometimes|required|string',
            'phone_number' => 'nullable|string',
            'age' => 'sometimes|required|integer',
            'email' => 'sometimes|required|email|unique:authors,email,' . $authorId,
        ];
    }
}