<?php

namespace App\Services;

use App\Models\Animal;
use App\Models\Produccion;
use App\Models\RegistroMedico;
use App\Models\Reproduccion;
use App\Models\Transaccion;
use Carbon\Carbon;

class DashboardService
{
    public function datosAdmin(): array
    {
        $totalGanado = Animal::count();
        $enOrdena    = Animal::whereIn('estado', ['En Ordeña', 'Lactante'])->count();
        $tratamiento = RegistroMedico::where('estado', 'activo')->count();
        $partos30d   = Reproduccion::where('estado', 'gestante')
            ->whereBetween('fecha_parto_estimada', [today(), today()->addDays(30)])
            ->count();

        // Finanzas del mes actual
        $ingresosMes = Transaccion::where('tipo', 'ingreso')
            ->whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)
            ->sum('monto');
        $gastosMes = Transaccion::where('tipo', 'gasto')
            ->whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)
            ->sum('monto');

        // Producción del mes actual
        $litrosMes = Produccion::whereMonth('fecha_registro', now()->month)
            ->whereYear('fecha_registro', now()->year)
            ->sum('litros');

        // Serie de los últimos 6 meses (Leche e Ingresos vs Gastos)
        $mesesLabels    = [];
        $serieLeche     = [];
        $serieIngresos  = [];
        $serieGastos    = [];

        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mesesLabels[] = ucfirst($fecha->locale('es')->isoFormat('MMM'));

            $serieLeche[] = round((float) Produccion::whereMonth('fecha_registro', $fecha->month)
                ->whereYear('fecha_registro', $fecha->year)->sum('litros'), 2);

            $serieIngresos[] = round((float) Transaccion::where('tipo', 'ingreso')
                ->whereMonth('fecha', $fecha->month)->whereYear('fecha', $fecha->year)->sum('monto'), 2);

            $serieGastos[] = round((float) Transaccion::where('tipo', 'gasto')
                ->whereMonth('fecha', $fecha->month)->whereYear('fecha', $fecha->year)->sum('monto'), 2);
        }

        // Composición del rebaño (Dona)
        $composicion = [
            'labels' => ['En Ordeña', 'Gestantes', 'Secas', 'Becerros', 'Toros'],
            'datos'  => [
                $enOrdena,
                Animal::where('estado', 'Gestante')->count(),
                Animal::where('estado', 'Seca')->count(),
                Animal::where('estado', 'Becerro/a')->count(),
                Animal::where('estado', 'Toro')->count(),
            ],
        ];

        // Salud por categoría (Dona/Barras)
        $saludCategorias = [
            'labels' => ['Enfermedad', 'Vacuna', 'Revisión'],
            'datos'  => [
                RegistroMedico::where('categoria', 'enfermedad')->count(),
                RegistroMedico::where('categoria', 'vacuna')->count(),
                RegistroMedico::where('categoria', 'revision')->count(),
            ],
        ];

        // Tablas recientes
        $alertasMedicas = RegistroMedico::with('animal')
            ->whereIn('estado', ['activo', 'programado'])
            ->orderBy('fecha')
            ->take(5)
            ->get();

        $ultimosMovimientos = Transaccion::with('usuario')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return compact(
            'totalGanado', 'enOrdena', 'tratamiento', 'partos30d',
            'ingresosMes', 'gastosMes', 'litrosMes',
            'mesesLabels', 'serieLeche', 'serieIngresos', 'serieGastos',
            'composicion', 'saludCategorias', 'alertasMedicas', 'ultimosMovimientos'
        );
    }

    public function datosVeterinario(): array
    {
        $enTratamiento = RegistroMedico::where('estado', 'activo')->count();
        $programados   = RegistroMedico::where('estado', 'programado')->count();
        $gestantes     = Reproduccion::where('estado', 'gestante')->count();
        $partos30d     = Reproduccion::where('estado', 'gestante')
            ->whereBetween('fecha_parto_estimada', [today(), today()->addDays(30)])
            ->count();

        $saludCategorias = [
            'labels' => ['Enfermedad', 'Vacuna', 'Revisión'],
            'datos'  => [
                RegistroMedico::where('categoria', 'enfermedad')->count(),
                RegistroMedico::where('categoria', 'vacuna')->count(),
                RegistroMedico::where('categoria', 'revision')->count(),
            ],
        ];

        $estadoReproductivo = [
            'labels' => ['Gestantes', 'En Observación', 'Vacías'],
            'datos'  => [
                $gestantes,
                Reproduccion::where('estado', 'observacion')->count(),
                Reproduccion::where('estado', 'vacia')->count(),
            ],
        ];

        $casosActivos = RegistroMedico::with('animal')
            ->whereIn('estado', ['activo', 'programado'])
            ->orderBy('fecha')
            ->take(6)
            ->get();

        $proximosPartos = Reproduccion::with('animal')
            ->where('estado', 'gestante')
            ->whereNotNull('fecha_parto_estimada')
            ->orderBy('fecha_parto_estimada')
            ->take(6)
            ->get();

        return compact(
            'enTratamiento', 'programados', 'gestantes', 'partos30d',
            'saludCategorias', 'estadoReproductivo', 'casosActivos', 'proximosPartos'
        );
    }

    public function datosVaquero(): array
    {
        $litrosHoy    = Produccion::whereDate('fecha_registro', today())->sum('litros');
        $litrosManana = Produccion::whereDate('fecha_registro', today())->where('turno', 'manana')->sum('litros');
        $litrosTarde  = Produccion::whereDate('fecha_registro', today())->where('turno', 'tarde')->sum('litros');
        $vacasOrdena  = Animal::whereIn('estado', ['En Ordeña', 'Lactante'])->count();

        // Gráfica de últimos 7 días
        $diasLabels = [];
        $serie7Dias = [];
        for ($i = 6; $i >= 0; $i--) {
            $dia = Carbon::today()->subDays($i);
            $diasLabels[] = ucfirst($dia->locale('es')->isoFormat('ddd D'));
            $serie7Dias[] = round((float) Produccion::whereDate('fecha_registro', $dia)->sum('litros'), 2);
        }

        $ultimasOrdenas = Produccion::with(['animal', 'usuario'])
            ->orderByDesc('fecha_registro')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return compact(
            'litrosHoy', 'litrosManana', 'litrosTarde', 'vacasOrdena',
            'diasLabels', 'serie7Dias', 'ultimasOrdenas'
        );
    }
}
