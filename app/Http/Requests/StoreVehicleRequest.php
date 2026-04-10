<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        $vehicleId = $this->route('vehicle')?->id;

        return [
            'registration_number' => ['required', 'string', 'max:50', 'unique:vehicles,registration_number' . ($vehicleId ? (',' . $vehicleId) : '')],
            'vehicle_type'        => ['required', 'in:bus,van,car,truck'],
            'capacity'            => ['required', 'integer', 'min:1', 'max:500'],
            'driver_id'           => ['nullable', 'integer', 'exists:users,id'],
            'plate_number'        => ['nullable', 'string', 'max:20'],
            'color'               => ['nullable', 'string', 'max:50'],
            'model_year'          => ['nullable', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'notes'               => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'registration_number.required' => 'Le numéro d\'immatriculation est obligatoire.',
            'registration_number.unique' => 'Ce numéro d\'immatriculation existe déjà.',
            'vehicle_type.required' => 'Le type de véhicule est obligatoire.',
            'capacity.required' => 'La capacité est obligatoire.',
            'capacity.min' => 'La capacité doit être au moins 1.',
            'driver_id.exists' => 'Le conducteur sélectionné est invalide.',
            'model_year.integer' => 'L\'année du modèle doit être un nombre.',
            'model_year.min' => 'L\'année du modèle ne peut pas être avant 1990.',
        ];
    }
}
