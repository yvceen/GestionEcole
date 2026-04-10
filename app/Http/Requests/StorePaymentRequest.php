<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'admin' || Auth::user()?->role === 'parent';
    }

    public function rules(): array
    {
        return [
            'student_fee_id'  => ['required', 'integer', 'exists:parent_student_fees,id'],
            'amount'          => ['required', 'numeric', 'min:0.01'],
            'payment_date'    => ['required', 'date', 'before_or_equal:today'],
            'payment_method'  => ['required', 'in:cash,check,transfer,card,other'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes'           => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_fee_id.required' => 'Les frais d\'étudiant sont obligatoires.',
            'student_fee_id.exists' => 'Les frais d\'étudiant sélectionnés sont invalides.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant doit être supérieur à zéro.',
            'payment_date.required' => 'La date de paiement est obligatoire.',
            'payment_date.before_or_equal' => 'La date de paiement ne peut pas être dans le futur.',
            'payment_method.required' => 'La méthode de paiement est obligatoire.',
        ];
    }
}
