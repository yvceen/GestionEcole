<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'route_name'      => ['required', 'string', 'max:255'],
            'vehicle_id'      => ['nullable', 'integer', 'exists:vehicles,id'],
            'start_point'     => ['required', 'string', 'max:255'],
            'end_point'       => ['required', 'string', 'max:255'],
            'distance_km'     => ['nullable', 'numeric', 'min:0'],
            'monthly_fee'     => ['required', 'numeric', 'min:0'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1'],
            'stops'           => ['required', 'json'],
        ];
    }

    public function messages(): array
    {
        return [
            'route_name.required' => 'Le nom de la route est obligatoire.',
            'start_point.required' => 'Le point de départ est obligatoire.',
            'end_point.required' => 'Le point d\'arrivée est obligatoire.',
            'monthly_fee.required' => 'Le tarif mensuel est obligatoire.',
            'monthly_fee.numeric' => 'Le tarif mensuel doit être un nombre.',
            'vehicle_id.exists' => 'Le véhicule sélectionné est invalide.',
            'distance_km.numeric' => 'La distance doit être un nombre.',
        ];
    }
}
