<?php

namespace App\Http\Requests\Salud;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarRegistroMedicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'veterinario'], true);
    }

    public function rules(): array
    {
        return [
            'animal_id'               => ['nullable', 'exists:animales,id'],
            'lote_nombre'             => ['nullable', 'string', 'max:255'],
            'fecha'                   => ['required', 'date'],
            'categoria'               => ['required', 'in:enfermedad,vacuna,revision'],
            'diagnostico_tratamiento' => ['required', 'string', 'max:255'],
            'estado'                  => ['required', 'in:activo,programado,completado'],
            'veterinario'             => ['nullable', 'string', 'max:255'],
            'costo'                   => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required'                   => 'La fecha es obligatoria.',
            'diagnostico_tratamiento.required' => 'Describe el diagnóstico o procedimiento.',
            'costo.min'                        => 'El costo no puede ser negativo.',
        ];
    }
}
