<?php

namespace Database\Seeders;

use App\Models\Reporte;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

class ReporteSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = User::query()
            ->whereIn('role', ['admin', 'veterinario'])
            ->orderBy('id')
            ->get();

        if ($usuarios->isEmpty()) {
            throw new RuntimeException('ReporteSeeder requiere un usuario administrador o veterinario.');
        }

        $reportes = [
            ['categoria' => 'Censo de Ganado',          'formato' => 'PDF'],
            ['categoria' => 'Censo de Ganado',          'formato' => 'CSV'],
            ['categoria' => 'Producción Lechera',       'formato' => 'PDF'],
            ['categoria' => 'Producción Lechera',       'formato' => 'CSV'],
            ['categoria' => 'Historial Sanitario',      'formato' => 'PDF'],
            ['categoria' => 'Historial Sanitario',      'formato' => 'CSV'],
            ['categoria' => 'Libro Mayor Financiero',  'formato' => 'PDF'],
            ['categoria' => 'Libro Mayor Financiero',  'formato' => 'CSV'],
            ['categoria' => 'Control Reproductivo',    'formato' => 'PDF'],
            ['categoria' => 'Control Reproductivo',    'formato' => 'CSV'],
        ];

        foreach ($reportes as $index => $reporte) {
            $fecha = Carbon::now()->subDays($index * 3);
            $hora = sprintf('%02d%02d00', 9 + ($index % 7), ($index * 7) % 60);
            $nombreBase = Str::slug($reporte['categoria'], '_');
            $extension = strtolower($reporte['formato']);
            $nombreDocumento = sprintf(
                'Reporte_%s_%s_%s.%s',
                $nombreBase,
                $fecha->format('Y-m-d'),
                $hora,
                $extension
            );

            $usuario = $usuarios[$index % $usuarios->count()];

            // Una combinación categoría/formato representa una entrada de auditoría del demo.
            Reporte::updateOrCreate(
                [
                    'categoria' => $reporte['categoria'],
                    'formato' => $reporte['formato'],
                ],
                [
                    'nombre_documento' => $nombreDocumento,
                    'user_id' => $usuario->id,
                ]
            );
        }
    }
}
