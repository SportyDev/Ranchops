<?php

namespace App\Http\Controllers;

use App\Http\Requests\Salud\ActualizarRegistroMedicoRequest;
use App\Http\Requests\Salud\GuardarRegistroMedicoRequest;
use App\Models\Animal;
use App\Models\RegistroMedico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaludController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = RegistroMedico::with(['animal', 'usuario']);

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->where(function ($q) use ($termino) {
                $q->where('lote_nombre', 'ilike', "%{$termino}%")
                  ->orWhere('diagnostico_tratamiento', 'ilike', "%{$termino}%")
                  ->orWhere('veterinario', 'ilike', "%{$termino}%")
                  ->orWhereHas('animal', function ($qa) use ($termino) {
                      $qa->where('arete', 'ilike', "%{$termino}%")
                         ->orWhere('nombre', 'ilike', "%{$termino}%");
                  });
            });
        }

        if ($request->filled('categoria')) {
            $consulta->where('categoria', $request->input('categoria'));
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->input('estado'));
        }

        $resumen = [
            'activos'     => RegistroMedico::where('estado', 'activo')->count(),
            'programados' => RegistroMedico::where('estado', 'programado')->count(),
            'gasto_mes'   => RegistroMedico::whereMonth('fecha', now()->month)
                                ->whereYear('fecha', now()->year)
                                ->sum('costo'),
        ];

        $registros = $consulta->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $animales = Animal::orderBy('arete')->get(['id', 'arete', 'nombre']);

        return view('salud.index', compact('registros', 'resumen', 'animales'));
    }

    public function store(GuardarRegistroMedicoRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['user_id'] = $request->user()->id;
        $datos['costo'] = $datos['costo'] ?? 0;

        RegistroMedico::create($datos);

        return redirect()->route('salud.index')
            ->with('exito', 'Registro médico guardado correctamente.');
    }

    public function update(ActualizarRegistroMedicoRequest $request, RegistroMedico $salud): RedirectResponse
    {
        $datos = $request->validated();
        $datos['costo'] = $datos['costo'] ?? 0;

        $salud->update($datos);

        return redirect()->route('salud.index')
            ->with('exito', 'Registro médico actualizado correctamente.');
    }

    public function destroy(RegistroMedico $salud): RedirectResponse
    {
        $salud->delete();

        return redirect()->route('salud.index')
            ->with('exito', 'Registro médico eliminado.');
    }
}
