<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'teacher';
    }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string', 'max:1000'],
            'course_id'          => ['required', 'integer', 'exists:courses,id'],
            'assessment_type'    => ['required', 'in:quiz,exam,project,homework'],
            'total_score'        => ['required', 'numeric', 'min:0', 'max:1000'],
            'due_date'           => ['required', 'date', 'after:today'],
            'weight_percentage'  => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de l\'évaluation est obligatoire.',
            'course_id.required' => 'Le cours est obligatoire.',
            'course_id.exists' => 'Le cours sélectionné est invalide.',
            'assessment_type.required' => 'Le type d\'évaluation est obligatoire.',
            'total_score.required' => 'La note totale est obligatoire.',
            'total_score.numeric' => 'La note totale doit être un nombre.',
            'due_date.required' => 'La date limite est obligatoire.',
            'due_date.after' => 'La date limite doit être dans le futur.',
        ];
    }
}
