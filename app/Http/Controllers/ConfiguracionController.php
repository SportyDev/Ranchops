<?php

namespace App\Http\Controllers;

use App\Http\Requests\Configuracion\ActualizarUsuarioRequest;
use App\Http\Requests\Configuracion\GuardarUsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ConfiguracionController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = User::query();

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->where(function ($q) use ($termino) {
                $q->where('name', 'ilike', "%{$termino}%")
                  ->orWhere('email', 'ilike', "%{$termino}%");
            });
        }

        if ($request->filled('role')) {
            $consulta->where('role', $request->input('role'));
        }

        $resumen = [
            'total'        => User::count(),
            'admins'       => User::where('role', 'admin')->count(),
            'veterinarios' => User::where('role', 'veterinario')->count(),
            'vaqueros'     => User::where('role', 'vaquero')->count(),
        ];

        $usuarios = $consulta->orderBy('name')->paginate(12)->withQueryString();

        return view('configuracion.index', compact('usuarios', 'resumen'));
    }

    public function store(GuardarUsuarioRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['password'] = Hash::make($datos['password']);

        User::create($datos);

        return redirect()->route('configuracion.index')
            ->with('exito', 'Usuario creado correctamente.');
    }

    public function update(ActualizarUsuarioRequest $request, User $usuario): RedirectResponse
    {
        $datos = $request->validated();

        // Si el campo contraseña viene vacío, se conserva la actual
        if (!empty($datos['password'])) {
            $datos['password'] = Hash::make($datos['password']);
        } else {
            unset($datos['password']);
        }

        // Evita que el admin actual se quite su propio rol de administrador
        if ($usuario->id === $request->user()->id && $datos['role'] !== 'admin') {
            return redirect()->route('configuracion.index')
                ->with('error', 'No puedes cambiar tu propio rol de administrador.');
        }

        $usuario->update($datos);

        return redirect()->route('configuracion.index')
            ->with('exito', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return redirect()->route('configuracion.index')
                ->with('error', 'No puedes eliminar tu propia cuenta activa.');
        }

        $usuario->delete();

        return redirect()->route('configuracion.index')
            ->with('exito', 'Usuario eliminado del sistema.');
    }
}
