<?php

namespace App\Http\Requests\Authors;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'phone_number' => 'nullable|string',
            'age' => 'required|integer',
            'email' => 'required|email|unique:authors,email',
        ];
    }
}