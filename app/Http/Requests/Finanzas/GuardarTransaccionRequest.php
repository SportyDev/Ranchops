<?php

namespace App\Http\Requests\Finanzas;

use Illuminate\Foundation\Http\FormRequest;

class GuardarTransaccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'tipo'        => ['required', 'in:ingreso,gasto'],
            'categoria'   => ['required', 'string', 'max:255'],
            'monto'       => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'fecha'       => ['required', 'date', 'before_or_equal:today'],
            'descripcion' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tipo.in'               => 'El tipo debe ser Ingreso o Gasto.',
            'categoria.required'    => 'Selecciona una categoría.',
            'monto.required'        => 'Ingresa el monto del movimiento.',
            'monto.min'             => 'El monto debe ser mayor a $0.00.',
            'fecha.required'        => 'La fecha es obligatoria.',
            'fecha.before_or_equal' => 'La fecha no puede ser futura.',
            'descripcion.required'  => 'Escribe un concepto o descripción.',
        ];
    }
}
