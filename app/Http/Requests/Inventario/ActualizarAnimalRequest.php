<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarAnimalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'veterinario'], true);
    }

    public function rules(): array
    {
        $animalId = $this->route('animal')->id;

        return [
            'arete'            => ['required', 'string', 'max:255', Rule::unique('animales', 'arete')->ignore($animalId)],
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
            'arete.required' => 'El ID de arete es obligatorio.',
            'arete.unique'   => 'Otro animal ya tiene registrado este arete.',
            'foto.image'     => 'El archivo debe ser una imagen válida.',
            'foto.max'       => 'La foto no debe superar los 3 MB.',
        ];
    }
}
