<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Authorization handled in controller (schoolId check)
        return true;
    }

    public function rules(): array
    {
        return [
            'subject'          => ['nullable', 'string', 'max:255'],
            'body'             => ['required', 'string', 'min:5', 'max:5000'],

            // Teacher sending to classroom or parents
            'classroom_id'     => ['nullable', 'integer', 'exists:classrooms,id'],
            'parent_ids'       => ['nullable', 'array'],
            'parent_ids.*'     => ['integer', 'exists:users,id'],

            // Admin sending to classes or users
            'teacher_ids'      => ['nullable', 'array'],
            'teacher_ids.*'    => ['integer', 'exists:users,id'],

            // Parent sending to admin/teachers
            'recipient_id'     => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required'     => 'Le message est obligatoire.',
            'body.min'          => 'Le message doit contenir au moins 5 caractères.',
            'body.max'          => 'Le message ne doit pas dépasser 5000 caractères.',
            'subject.max'       => 'Le sujet ne doit pas dépasser 255 caractères.',
            'classroom_id.exists' => 'La classe sélectionnée est invalide.',
            'parent_ids.*.exists' => 'Un ou plusieurs parents sont invalides.',
            'teacher_ids.*.exists' => 'Un ou plusieurs enseignants sont invalides.',
            'recipient_id.exists' => 'Le destinataire sélectionné est invalide.',
        ];
    }
}
