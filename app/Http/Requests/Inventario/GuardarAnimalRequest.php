<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;

class GuardarAnimalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'veterinario'], true);
    }

    public function rules(): array
    {
        return [
            'arete'            => ['required', 'string', 'max:255', 'unique:animales,arete'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'nombre'           => ['nullable', 'string', 'max:255'],
            'raza'             => ['required', 'string', 'max:255'],
            'sexo'             => ['required', 'in:hembra,macho'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'estado'           => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'arete.required'            => 'El ID de arete es obligatorio.',
            'arete.unique'              => 'Este número de arete ya está registrado.',
            'foto.image'                => 'El archivo debe ser una imagen válida.',
            'foto.max'                  => 'La foto no debe superar los 3 MB.',
            'raza.required'             => 'Selecciona o escribe una raza.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
        ];
    }
}
