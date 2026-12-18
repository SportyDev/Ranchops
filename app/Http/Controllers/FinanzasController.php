<?php

namespace App\Http\Controllers;

use App\Http\Requests\Finanzas\GuardarTransaccionRequest;
use App\Models\Transaccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanzasController extends Controller
{
    public function index(Request $request): View
    {
        // Balance del mes actual
        $mesActual = Transaccion::whereMonth('fecha', now()->month)
            ->whereYear('fecha', now()->year);

        $ingresosMes = (clone $mesActual)->where('tipo', 'ingreso')->sum('monto');
        $gastosMes   = (clone $mesActual)->where('tipo', 'gasto')->sum('monto');
        $utilidadMes = $ingresosMes - $gastosMes;
        $margen      = $ingresosMes > 0 ? ($utilidadMes / $ingresosMes) * 100 : 0;

        $balance = [
            'ingresos'        => $ingresosMes,
            'gastos'          => $gastosMes,
            'utilidad'        => $utilidadMes,
            'margen'          => $margen,
            'leche'           => (clone $mesActual)->where('tipo', 'ingreso')->where('categoria', 'Leche')->sum('monto'),
            'venta_ganado'    => (clone $mesActual)->where('tipo', 'ingreso')->where('categoria', 'Venta Ganado')->sum('monto'),
            'alimento'        => (clone $mesActual)->where('tipo', 'gasto')->where('categoria', 'Alimento')->sum('monto'),
            'veterinaria'     => (clone $mesActual)->where('tipo', 'gasto')->where('categoria', 'Veterinaria')->sum('monto'),
            'nomina_otros'    => (clone $mesActual)->where('tipo', 'gasto')->whereIn('categoria', ['Nómina', 'Otros'])->sum('monto'),
        ];

        // Listado filtrado
        $consulta = Transaccion::with('usuario');

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->where(function ($q) use ($termino) {
                $q->where('descripcion', 'ilike', "%{$termino}%")
                  ->orWhere('categoria', 'ilike', "%{$termino}%");
            });
        }

        if ($request->filled('tipo')) {
            $consulta->where('tipo', $request->input('tipo'));
        }

        if ($request->filled('categoria')) {
            $consulta->where('categoria', $request->input('categoria'));
        }

        if ($request->filled('desde')) {
            $consulta->whereDate('fecha', '>=', $request->input('desde'));
        }

        if ($request->filled('hasta')) {
            $consulta->whereDate('fecha', '<=', $request->input('hasta'));
        }

        $transacciones = $consulta->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categorias = [
            'ingreso' => ['Leche', 'Venta Ganado', 'Otros'],
            'gasto'   => ['Alimento', 'Veterinaria', 'Nómina', 'Otros'],
        ];

        return view('finanzas.index', compact('balance', 'transacciones', 'categorias'));
    }

    public function store(GuardarTransaccionRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['user_id'] = $request->user()->id;

        Transaccion::create($datos);

        $etiqueta = $datos['tipo'] === 'ingreso' ? 'Ingreso' : 'Gasto';

        return redirect()->route('finanzas.index')
            ->with('exito', "{$etiqueta} registrado correctamente en el libro mayor.");
    }
}
