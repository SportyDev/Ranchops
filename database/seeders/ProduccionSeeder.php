<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Produccion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class ProduccionSeeder extends Seeder
{
    public function run(): void
    {
        // Solo vacas hembras en ordeña; no se incluyen toros ni becerros machos.
        $hembras = Animal::query()
            ->where('sexo', 'hembra')
            ->where('estado', 'En Ordeña')
            ->orderBy('id')
            ->get();

        $vaqueros = User::query()
            ->where('role', 'vaquero')
            ->orderBy('email')
            ->get();

        if ($hembras->isEmpty()) {
            throw new RuntimeException('ProduccionSeeder requiere animales hembras en estado "En Ordeña".');
        }

        if ($vaqueros->isEmpty()) {
            throw new RuntimeException('ProduccionSeeder requiere al menos un usuario con role "vaquero".');
        }

        $hoy = Carbon::now()->startOfDay();
        $inicio = $hoy->copy()->subMonths(6)->startOfDay();
        $dias = (int) $inicio->diffInDays($hoy) + 1;

        // Reparte exactamente 400 registros a lo largo del periodo.
        $registrosPorDia = intdiv(400, $dias);
        $diasConRegistroExtra = 400 % $dias;

        for ($dia = 0; $dia < $dias; $dia++) {
            $fecha = $inicio->copy()->addDays($dia);
            $cantidad = $registrosPorDia + ($dia < $diasConRegistroExtra ? 1 : 0);

            for ($n = 0; $n < $cantidad; $n++) {
                $turno = match ($n) {
                    0 => 'manana',
                    1 => 'tarde',
                    default => ($dia % 2 === 0 ? 'manana' : 'tarde'),
                };

                $indiceAnimal = ($dia * 3 + $n) % $hembras->count();
                $animal = $hembras[$indiceAnimal];
                $vaquero = $vaqueros[($dia + $n) % $vaqueros->count()];

                $fechaRegistro = $fecha->copy()
                    ->setTime($turno === 'manana' ? 6 : 17, 0)
                    ->format('Y-m-d H:i:s');

                // Valor reproducible dentro del rango permitido: 8.50 a 26.00 litros.
                $litros = 8.50 + (($dia * 11 + $n * 23 + $indiceAnimal * 7) % 176) / 10;

                Produccion::updateOrCreate(
                    [
                        'animal_id' => $animal->id,
                        'turno' => $turno,
                        'fecha_registro' => $fechaRegistro,
                    ],
                    [
                        'user_id' => $vaquero->id,
                        'litros' => number_format($litros, 2, '.', ''),
                    ]
                );
            }
        }
    }
}
