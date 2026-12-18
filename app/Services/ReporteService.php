<?php

namespace App\Services;

use App\Models\Animal;
use App\Models\Produccion;
use App\Models\RegistroMedico;
use App\Models\Reporte;
use App\Models\Reproduccion;
use App\Models\Transaccion;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteService
{
    public function obtenerDatos(
        string $categoria,
        ?string $desde = null,
        ?string $hasta = null,
        ?string $estado = null,
        ?string $buscar = null
    ): array {
        return match ($categoria) {
            'inventario' => [
                'titulo'      => 'Censo de Ganado',
                'encabezados' => ['Arete', 'Nombre', 'Raza', 'Sexo', 'Nacimiento', 'Estado'],
                'filas'       => Animal::query()
                    ->when($estado, fn ($q) => $q->where('estado', $estado))
                    ->when($buscar, fn ($q) => $q->where(function ($sub) use ($buscar) {
                        $sub->where('arete', 'ilike', "%{$buscar}%")
                            ->orWhere('nombre', 'ilike', "%{$buscar}%");
                    }))
                    ->orderBy('arete')
                    ->get()
                    ->map(fn ($a) => [
                        $a->arete,
                        $a->nombre ?: 'Sin nombre',
                        $a->raza,
                        ucfirst($a->sexo),
                        $a->fecha_nacimiento?->format('d/m/Y') ?? '—',
                        $a->estado,
                    ])->toArray(),
            ],

            'produccion' => [
                'titulo'      => 'Producción Lechera',
                'encabezados' => ['Fecha y Hora', 'Turno', 'Arete', 'Vaca', 'Litros', 'Registrado por'],
                'filas'       => Produccion::with(['animal', 'usuario'])
                    ->when($desde, fn ($q) => $q->whereDate('fecha_registro', '>=', $desde))
                    ->when($hasta, fn ($q) => $q->whereDate('fecha_registro', '<=', $hasta))
                    ->when($buscar, fn ($q) => $q->whereHas('animal', fn ($qa) => $qa->where('arete', 'ilike', "%{$buscar}%")->orWhere('nombre', 'ilike', "%{$buscar}%")))
                    ->orderByDesc('fecha_registro')
                    ->get()
                    ->map(fn ($p) => [
                        $p->fecha_registro->format('d/m/Y H:i'),
                        $p->turno === 'manana' ? 'Mañana' : 'Tarde',
                        $p->animal->arete ?? '—',
                        $p->animal->nombre ?: 'Sin nombre',
                        number_format($p->litros, 2),
                        $p->usuario->name ?? '—',
                    ])->toArray(),
            ],

            'salud' => [
                'titulo'      => 'Historial Sanitario',
                'encabezados' => ['Fecha', 'Categoría', 'Animal / Lote', 'Diagnóstico', 'Estado', 'Veterinario', 'Costo (MXN)'],
                'filas'       => RegistroMedico::with('animal')
                    ->when($desde, fn ($q) => $q->whereDate('fecha', '>=', $desde))
                    ->when($hasta, fn ($q) => $q->whereDate('fecha', '<=', $hasta))
                    ->when($buscar, fn ($q) => $q->where('lote_nombre', 'ilike', "%{$buscar}%")
                        ->orWhereHas('animal', fn ($qa) => $qa->where('arete', 'ilike', "%{$buscar}%")->orWhere('nombre', 'ilike', "%{$buscar}%")))
                    ->orderByDesc('fecha')
                    ->get()
                    ->map(fn ($r) => [
                        $r->fecha->format('d/m/Y'),
                        ucfirst($r->categoria),
                        $r->animal ? "{$r->animal->arete} ({$r->animal->nombre})" : "Lote: {$r->lote_nombre}",
                        $r->diagnostico_tratamiento,
                        ucfirst($r->estado),
                        $r->veterinario ?: '—',
                        number_format($r->costo, 2),
                    ])->toArray(),
            ],

            'reproduccion' => [
                'titulo'      => 'Maternidad y Reproducción',
                'encabezados' => ['Arete', 'Vaca', 'Fecha Servicio', 'Método', 'Toro / Semen', 'Estado', 'Parto Estimado'],
                'filas'       => Reproduccion::with('animal')
                    ->when($desde, fn ($q) => $q->whereDate('fecha_servicio', '>=', $desde))
                    ->when($hasta, fn ($q) => $q->whereDate('fecha_servicio', '<=', $hasta))
                    ->when($buscar, fn ($q) => $q->whereHas('animal', fn ($qa) => $qa->where('arete', 'ilike', "%{$buscar}%")->orWhere('nombre', 'ilike', "%{$buscar}%")))
                    ->orderByDesc('fecha_servicio')
                    ->get()
                    ->map(fn ($r) => [
                        $r->animal->arete ?? '—',
                        $r->animal->nombre ?: 'Sin nombre',
                        $r->fecha_servicio->format('d/m/Y'),
                        $r->metodo,
                        $r->toro_semen ?: '—',
                        ucfirst($r->estado),
                        $r->fecha_parto_estimada?->format('d/m/Y') ?? 'N/A',
                    ])->toArray(),
            ],

            'finanzas' => [
                'titulo'      => 'Libro Mayor Financiero',
                'encabezados' => ['Fecha', 'Tipo', 'Categoría', 'Concepto', 'Monto (MXN)', 'Registrado por'],
                'filas'       => Transaccion::with('usuario')
                    ->when($desde, fn ($q) => $q->whereDate('fecha', '>=', $desde))
                    ->when($hasta, fn ($q) => $q->whereDate('fecha', '<=', $hasta))
                    ->when($buscar, fn ($q) => $q->where('descripcion', 'ilike', "%{$buscar}%")->orWhere('categoria', 'ilike', "%{$buscar}%"))
                    ->orderByDesc('fecha')
                    ->get()
                    ->map(fn ($t) => [
                        $t->fecha->format('d/m/Y'),
                        ucfirst($t->tipo),
                        $t->categoria,
                        $t->descripcion,
                        ($t->tipo === 'ingreso' ? '+' : '-') . number_format($t->monto, 2),
                        $t->usuario->name ?? 'Sistema',
                    ])->toArray(),
            ],

            default => abort(404, 'Categoría de reporte no válida.'),
        };
    }

    public function generarCsv(
        string $categoria,
        User $usuario,
        ?string $desde = null,
        ?string $hasta = null,
        ?string $estado = null,
        ?string $buscar = null,
        bool $personalizado = false
    ): StreamedResponse {
        $datos = $this->obtenerDatos($categoria, $desde, $hasta, $estado, $buscar);
        $prefijo = $personalizado ? 'Reporte_Especial_' : 'Reporte_';
        $nombreArchivo = "{$prefijo}{$categoria}_" . now()->format('Y-m-d_His') . '.csv';

        Reporte::create([
            'nombre_documento' => $nombreArchivo,
            'categoria'        => $datos['titulo'] . ($personalizado ? ' (Personalizado)' : ''),
            'formato'          => 'CSV',
            'user_id'          => $usuario->id,
        ]);

        return response()->streamDownload(function () use ($datos) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, $datos['encabezados']);

            foreach ($datos['filas'] as $fila) {
                fputcsv($salida, $fila);
            }

            fclose($salida);
        }, $nombreArchivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function generarPdf(
        string $categoria,
        User $usuario,
        ?string $desde = null,
        ?string $hasta = null,
        ?string $estado = null,
        ?string $buscar = null,
        bool $personalizado = false
    ): Response {
        $datos = $this->obtenerDatos($categoria, $desde, $hasta, $estado, $buscar);
        $prefijo = $personalizado ? 'Reporte_Especial_' : 'Reporte_';
        $nombreArchivo = "{$prefijo}{$categoria}_" . now()->format('Y-m-d_His') . '.pdf';

        Reporte::create([
            'nombre_documento' => $nombreArchivo,
            'categoria'        => $datos['titulo'] . ($personalizado ? ' (Personalizado)' : ''),
            'formato'          => 'PDF',
            'user_id'          => $usuario->id,
        ]);

        $pdf = Pdf::loadView('reportes.pdf', [
            'titulo'      => $datos['titulo'],
            'encabezados' => $datos['encabezados'],
            'filas'       => $datos['filas'],
            'desde'       => $desde,
            'hasta'       => $hasta,
            'generadoPor' => $usuario->name,
        ])->setPaper('letter', 'landscape');

        return $pdf->download($nombreArchivo);
    }
}
