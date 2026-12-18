<?php

namespace App\Http\Requests\Produccion;

use Illuminate\Foundation\Http\FormRequest;

class GuardarProduccionRequest extends FormRequest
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
            'animal_id.required'             => 'Selecciona una vaca del inventario.',
            'animal_id.exists'               => 'El animal seleccionado no existe.',
            'litros.required'                => 'Ingresa los litros ordeñados.',
            'litros.min'                     => 'La cantidad debe ser mayor a 0 litros.',
            'turno.in'                       => 'El turno debe ser Mañana o Tarde.',
            'fecha_registro.before_or_equal' => 'La fecha no puede ser futura.',
        ];
    }
}
