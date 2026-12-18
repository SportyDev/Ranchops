<?php

namespace App\Http\Requests\Reproduccion;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarReproduccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'veterinario'], true);
    }

    public function rules(): array
    {
        return [
            'animal_id'            => ['required', 'exists:animales,id'],
            'fecha_servicio'       => ['required', 'date', 'before_or_equal:today'],
            'metodo'               => ['required', 'string', 'max:255'],
            'toro_semen'           => ['nullable', 'string', 'max:255'],
            'estado'               => ['required', 'in:gestante,observacion,vacia'],
            'fecha_parto_estimada' => ['nullable', 'date', 'after:fecha_servicio'],
        ];
    }

    public function messages(): array
    {
        return [
            'animal_id.required'         => 'Selecciona una vaca del inventario.',
            'fecha_servicio.required'    => 'La fecha del servicio es obligatoria.',
            'fecha_parto_estimada.after' => 'La fecha de parto estimada debe ser posterior al servicio.',
        ];
    }
}
