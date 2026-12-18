<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reproduccion\ActualizarReproduccionRequest;
use App\Http\Requests\Reproduccion\GuardarReproduccionRequest;
use App\Models\Animal;
use App\Models\Reproduccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReproduccionController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = Reproduccion::with(['animal', 'usuario']);

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->where(function ($q) use ($termino) {
                $q->where('toro_semen', 'ilike', "%{$termino}%")
                  ->orWhere('metodo', 'ilike', "%{$termino}%")
                  ->orWhereHas('animal', function ($qa) use ($termino) {
                      $qa->where('arete', 'ilike', "%{$termino}%")
                         ->orWhere('nombre', 'ilike', "%{$termino}%");
                  });
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->input('estado'));
        }

        $resumen = [
            'proximos_partos' => Reproduccion::where('estado', 'gestante')
                ->whereBetween('fecha_parto_estimada', [today(), today()->addDays(30)])
                ->count(),
            'gestantes'       => Reproduccion::where('estado', 'gestante')->count(),
            'observacion'     => Reproduccion::where('estado', 'observacion')->count(),
        ];

        $reproducciones = $consulta->orderByDesc('fecha_servicio')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        // Solo hembras para el buscador del modal
        $animales = Animal::where('sexo', 'hembra')
            ->orderBy('arete')
            ->get(['id', 'arete', 'nombre']);

        return view('reproduccion.index', compact('reproducciones', 'resumen', 'animales'));
    }

    public function store(GuardarReproduccionRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['user_id'] = $request->user()->id;

        if ($datos['estado'] !== 'gestante') {
            $datos['fecha_parto_estimada'] = null;
        }

        Reproduccion::create($datos);

        return redirect()->route('reproduccion.index')
            ->with('exito', 'Registro reproductivo guardado correctamente.');
    }

    public function update(ActualizarReproduccionRequest $request, Reproduccion $reproduccion): RedirectResponse
    {
        $datos = $request->validated();

        if ($datos['estado'] !== 'gestante') {
            $datos['fecha_parto_estimada'] = null;
        }

        $reproduccion->update($datos);

        return redirect()->route('reproduccion.index')
            ->with('exito', 'Registro reproductivo actualizado.');
    }

    public function destroy(Reproduccion $reproduccion): RedirectResponse
    {
        $reproduccion->delete();

        return redirect()->route('reproduccion.index')
            ->with('exito', 'Registro reproductivo eliminado.');
    }
}
