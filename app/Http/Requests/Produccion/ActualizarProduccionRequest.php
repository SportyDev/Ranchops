<?php

namespace App\Http\Requests\Produccion;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarProduccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'vaquero'], true);
    }

    public function rules(): array
    {
        return [
            'animal_id'      => ['required', 'exists:animales,id'],
            'litros'         => ['required', 'numeric', 'min:0.1', 'max:999.99'],
            'turno'          => ['required', 'in:manana,tarde'],
            'fecha_registro' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'animal_id.required' => 'Selecciona una vaca del inventario.',
            'litros.required'    => 'Ingresa los litros ordeñados.',
            'litros.min'         => 'La cantidad debe ser mayor a 0 litros.',
            'turno.in'           => 'El turno debe ser Mañana o Tarde.',
        ];
    }
}
