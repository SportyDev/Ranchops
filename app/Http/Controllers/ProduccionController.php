<?php

namespace App\Http\Controllers;

use App\Http\Requests\Produccion\ActualizarProduccionRequest;
use App\Http\Requests\Produccion\GuardarProduccionRequest;
use App\Models\Animal;
use App\Models\Produccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduccionController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = Produccion::with(['animal', 'usuario']);

        // Filtro rápido por período (hoy, ayer, semana, mes)
        $periodo = $request->input('periodo');
        if ($periodo === 'hoy') {
            $consulta->whereDate('fecha_registro', today());
        } elseif ($periodo === 'ayer') {
            $consulta->whereDate('fecha_registro', today()->subDay());
        } elseif ($periodo === 'semana') {
            $consulta->whereDate('fecha_registro', '>=', today()->subDays(6));
        } elseif ($periodo === 'mes') {
            $consulta->whereMonth('fecha_registro', now()->month)
                     ->whereYear('fecha_registro', now()->year);
        }

        // Rango de fechas manual
        if ($request->filled('desde')) {
            $consulta->whereDate('fecha_registro', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $consulta->whereDate('fecha_registro', '<=', $request->input('hasta'));
        }

        // Turno
        if ($request->filled('turno')) {
            $consulta->where('turno', $request->input('turno'));
        }

        // Búsqueda por arete o nombre
        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->whereHas('animal', function ($q) use ($termino) {
                $q->where('arete', 'ilike', "%{$termino}%")
                  ->orWhere('nombre', 'ilike', "%{$termino}%");
            });
        }

        // Resumen discreto sobre los filtros activos
        $resumen = [
            'total_litros' => (clone $consulta)->sum('litros'),
            'manana'       => (clone $consulta)->where('turno', 'manana')->sum('litros'),
            'tarde'        => (clone $consulta)->where('turno', 'tarde')->sum('litros'),
            'registros'    => (clone $consulta)->count(),
        ];

        $producciones = $consulta->orderByDesc('fecha_registro')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        // Solo hembras para el selector del modal
        $animales = Animal::where('sexo', 'hembra')
            ->orderBy('arete')
            ->get(['id', 'arete', 'nombre']);

        return view('produccion.index', compact('producciones', 'resumen', 'animales', 'periodo'));
    }

    public function store(GuardarProduccionRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['user_id'] = $request->user()->id;

        Produccion::create($datos);

        return redirect()->route('produccion.index')
            ->with('exito', 'Ordeña registrada correctamente.');
    }

    public function update(ActualizarProduccionRequest $request, Produccion $produccion): RedirectResponse
    {
        $produccion->update($request->validated());

        return redirect()->route('produccion.index')
            ->with('exito', 'Registro de producción actualizado.');
    }

    public function destroy(Produccion $produccion): RedirectResponse
    {
        $produccion->delete();

        return redirect()->route('produccion.index')
            ->with('exito', 'Registro de producción eliminado.');
    }
}
