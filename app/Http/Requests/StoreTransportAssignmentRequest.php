<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreTransportAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'student_id'     => ['required', 'integer', 'exists:students,id'],
            'route_id'       => ['required', 'integer', 'exists:routes,id'],
            'pickup_point'   => ['nullable', 'string', 'max:255'],
            'assigned_date'  => ['required', 'date', 'after_or_equal:today'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
       
{
    return [
        'student_id' => ['required', 'integer'],
        'vehicle_id' => ['required', 'integer'],
        'route_id'   => ['required', 'integer'],
        'period'     => ['required', 'in:morning,evening,both'],
        'pickup_point' => ['nullable', 'string', 'max:255'],
        'assigned_date' => ['required', 'date'],
        'ended_date' => ['nullable', 'date', 'after_or_equal:assigned_date'],
        'is_active' => ['nullable', 'boolean'],
        'notes' => ['nullable', 'string'],
    ];
}

}
