<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'teacher';
    }

    public function rules(): array
    {
        return [
            'student_id'      => ['required', 'integer', 'exists:students,id'],
            'assessment_id'   => ['required', 'integer', 'exists:assessments,id'],
            'score'           => ['required', 'numeric', 'min:0', 'max:1000'],
            'comment'         => ['nullable', 'string', 'max:500'],
            'feedback'        => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'L\'étudiant est obligatoire.',
            'student_id.exists' => 'L\'étudiant sélectionné est invalide.',
            'assessment_id.required' => 'L\'évaluation est obligatoire.',
            'assessment_id.exists' => 'L\'évaluation sélectionnée est invalide.',
            'score.required' => 'La note est obligatoire.',
            'score.numeric' => 'La note doit être un nombre.',
            'score.min' => 'La note ne peut pas être négative.',
        ];
    }
}
