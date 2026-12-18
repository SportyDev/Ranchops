<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Services\ReporteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function __construct(private ReporteService $reporteService) {}

    public function index(Request $request): View
    {
        $consulta = Reporte::with('usuario');

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->where(function ($q) use ($termino) {
                $q->where('nombre_documento', 'ilike', "%{$termino}%")
                  ->orWhere('categoria', 'ilike', "%{$termino}%")
                  ->orWhere('formato', 'ilike', "%{$termino}%");
            });
        }

        $historial = $consulta->latest()->paginate(10)->withQueryString();

        return view('reportes.index', compact('historial'));
    }

    public function exportarCsv(Request $request, string $categoria): StreamedResponse
    {
        $this->validarPermisoCategoria($request, $categoria);

        return $this->reporteService->generarCsv($categoria, $request->user());
    }

    public function exportarPdf(Request $request, string $categoria): Response
    {
        $this->validarPermisoCategoria($request, $categoria);

        return $this->reporteService->generarPdf($categoria, $request->user());
    }

    public function personalizado(Request $request): StreamedResponse|Response
    {
        $datos = $request->validate([
            'categoria' => ['required', 'in:inventario,produccion,salud,reproduccion,finanzas'],
            'formato'   => ['required', 'in:csv,pdf'],
            'desde'     => ['nullable', 'date'],
            'hasta'     => ['nullable', 'date', 'after_or_equal:desde'],
            'estado'    => ['nullable', 'string', 'max:100'],
            'buscar'    => ['nullable', 'string', 'max:100'],
        ], [
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ]);

        $this->validarPermisoCategoria($request, $datos['categoria']);

        return $datos['formato'] === 'pdf'
            ? $this->reporteService->generarPdf(
                $datos['categoria'],
                $request->user(),
                $datos['desde'] ?? null,
                $datos['hasta'] ?? null,
                $datos['estado'] ?? null,
                $datos['buscar'] ?? null,
                true
            )
            : $this->reporteService->generarCsv(
                $datos['categoria'],
                $request->user(),
                $datos['desde'] ?? null,
                $datos['hasta'] ?? null,
                $datos['estado'] ?? null,
                $datos['buscar'] ?? null,
                true
            );
    }

    private function validarPermisoCategoria(Request $request, string $categoria): void
    {
        if ($categoria === 'finanzas' && $request->user()->role !== 'admin') {
            abort(403, 'Solo el administrador puede exportar reportes financieros.');
        }
    }
}
