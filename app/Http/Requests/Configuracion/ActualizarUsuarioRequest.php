<?php

namespace App\Http\Requests\Configuracion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $usuarioId = $this->route('usuario')->id;

        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuarioId)],
            'role'     => ['required', 'in:admin,veterinario,vaquero'],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.unique'  => 'Otro usuario ya tiene registrado este correo.',
            'role.in'       => 'Selecciona un rol válido.',
            'password.min'  => 'La nueva contraseña debe tener al menos 8 caracteres.',
        ];
    }
}
