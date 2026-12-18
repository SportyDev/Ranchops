<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Reproduccion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class ReproduccionSeeder extends Seeder
{
    public function run(): void
    {
        $hembras = Animal::query()
            ->where('sexo', 'hembra')
            ->orderBy('id')
            ->take(25)
            ->get();

        $veterinarios = User::query()
            ->where('role', 'veterinario')
            ->orderBy('email')
            ->get();

        if ($hembras->count() < 25 || $veterinarios->isEmpty()) {
            throw new RuntimeException('ReproduccionSeeder requiere al menos 25 hembras y un veterinario.');
        }

        $hoy = Carbon::now()->startOfDay();
        $diasPartoCercano = [5, 8, 11, 14, 17, 20, 22, 24, 27, 30];
        $diasPartoLejano = [45, 60, 75, 90, 110];

        foreach ($hembras as $index => $animal) {
            if ($index < 15) {
                $diasHastaParto = $index < 10
                    ? $diasPartoCercano[$index]
                    : $diasPartoLejano[$index - 10];

                // La fecha estimada siempre es exactamente 283 días después del servicio.
                $fechaParto = $hoy->copy()->addDays($diasHastaParto);
                $fechaServicio = $fechaParto->copy()->subDays(283);
                $estado = 'gestante';
            } elseif ($index < 20) {
                $diasDesdeServicio = 14 + (($index - 15) * 7);
                $fechaServicio = $hoy->copy()->subDays($diasDesdeServicio);
                $fechaParto = null;
                $estado = 'observacion';
            } else {
                $diasDesdeServicio = 55 + (($index - 20) * 13);
                $fechaServicio = $hoy->copy()->subDays($diasDesdeServicio);
                $fechaParto = null;
                $estado = 'vacia';
            }

            $metodo = $index % 2 === 0
                ? 'Inseminación Artificial'
                : 'Monta Natural';

            $torosYSemen = [
                'Semen Holstein HN-402',
                'Semen Jersey JY-118',
                'Toro Brahman Centauro',
                'Semen Suizo SZ-233',
                'Toro Charolais Relámpago',
                'Semen Angus AG-517',
            ];

            $veterinario = $veterinarios[$index % $veterinarios->count()];

            Reproduccion::updateOrCreate(
                ['animal_id' => $animal->id],
                [
                    'user_id' => $veterinario->id,
                    'fecha_servicio' => $fechaServicio->toDateString(),
                    'metodo' => $metodo,
                    'toro_semen' => $torosYSemen[$index % count($torosYSemen)],
                    'estado' => $estado,
                    'fecha_parto_estimada' => $fechaParto?->toDateString(),
                ]
            );
        }
    }
}
