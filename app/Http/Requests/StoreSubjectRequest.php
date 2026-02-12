<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255', 'unique:subjects,name'],
            'code'              => ['required', 'string', 'max:50', 'unique:subjects,code'],
            'description'       => ['nullable', 'string', 'max:1000'],
            'credit_hours'      => ['nullable', 'integer', 'min:1', 'max:100'],
            'is_mandatory'      => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la matière est obligatoire.',
            'name.unique' => 'Cette matière existe déjà.',
            'code.required' => 'Le code de la matière est obligatoire.',
            'code.unique' => 'Ce code existe déjà.',
            'credit_hours.integer' => 'Les heures de crédit doivent être un nombre entier.',
        ];
    }
}
