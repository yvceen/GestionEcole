<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name'         => ['required', 'string', 'max:255'],
            'birth_date'        => ['nullable', 'date', 'before:today'],
            'gender'            => ['nullable', 'in:male,female'],
            'parent_user_id'    => ['nullable', 'integer', 'exists:users,id'],
            'classroom_id'      => ['required', 'integer', 'exists:classrooms,id'],
            'tuition_monthly'   => ['required', 'numeric', 'min:0'],
            'canteen_monthly'   => ['nullable', 'numeric', 'min:0'],
            'transport_monthly' => ['nullable', 'numeric', 'min:0'],
            'insurance_yearly'  => ['nullable', 'numeric', 'min:0'],
            'insurance_paid'    => ['nullable', 'boolean'],
            'transport_enabled' => ['nullable', 'boolean'],
            'transport_route_id' => ['nullable', 'integer', 'exists:routes,id'],
            'transport_vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
            'transport_period' => ['nullable', 'in:morning,evening,both'],
            'transport_pickup_point' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Le nom complet est obligatoire.',
            'classroom_id.required' => 'La classe est obligatoire.',
            'classroom_id.exists' => 'La classe sélectionnée est invalide.',
            'parent_user_id.exists' => 'Le parent sélectionné est invalide.',
            'birth_date.date' => 'La date de naissance doit être une date valide.',
            'birth_date.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'tuition_monthly.required' => 'Les frais de scolarité sont obligatoires.',
            'tuition_monthly.numeric' => 'Les frais de scolarité doivent être un nombre.',
        ];
    }
}
