<?php

namespace Database\Seeders;

use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class FinanzasSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = User::query()
            ->whereIn('role', ['admin', 'vaquero'])
            ->orderBy('id')
            ->get();

        if ($usuarios->isEmpty()) {
            throw new RuntimeException('FinanzasSeeder requiere al menos un usuario administrador o vaquero.');
        }

        for ($index = 0; $index < 60; $index++) {
            if ($index < 27) {
                $tipo = 'ingreso';
                $categoria = 'Leche';
                $monto = 5500 + (($index * 431) % 3500);
                $descripcion = sprintf('Liquidación de leche semanal #%03d', $index + 1);
            } elseif ($index < 35) {
                $tipo = 'ingreso';
                $categoria = 'Venta Ganado';
                $monto = 18000 + (($index * 1733) % 14000);
                $descripcion = sprintf('Venta de ganado en pie #%03d', $index - 26);
            } elseif ($index < 40) {
                $tipo = 'ingreso';
                $categoria = 'Otros';
                $monto = 750 + (($index * 127) % 2250);
                $descripcion = sprintf('Ingreso por subproductos y servicios #%03d', $index - 34);
            } else {
                $numeroGasto = $index - 40;

                if ($numeroGasto < 8) {
                    $categoria = 'Alimento';
                    $monto = 3400 + (($numeroGasto * 389) % 3300);
                    $descripcion = sprintf('Compra de alimento y forraje #%03d', $numeroGasto + 1);
                } elseif ($numeroGasto < 13) {
                    $categoria = 'Veterinaria';
                    $monto = 900 + (($numeroGasto * 277) % 2400);
                    $descripcion = sprintf('Insumos y servicios veterinarios #%03d', $numeroGasto - 7);
                } elseif ($numeroGasto < 17) {
                    $categoria = 'Nómina';
                    $monto = 5500 + (($numeroGasto * 617) % 2800);
                    $descripcion = sprintf('Pago de nómina del personal #%03d', $numeroGasto - 12);
                } else {
                    $categoria = 'Otros';
                    $monto = 650 + (($numeroGasto * 191) % 1800);
                    $descripcion = sprintf('Gasto operativo y mantenimiento #%03d', $numeroGasto - 16);
                }

                $tipo = 'gasto';
            }

            // Distribución determinista a lo largo de los últimos seis meses, incluido el mes actual.
            $diasAtras = ($index * 37) % 181;
            $fecha = Carbon::now()->subDays($diasAtras)->toDateString();
            $usuario = $usuarios[$index % $usuarios->count()];

            // La descripción identifica cada transacción demo y evita duplicados al volver a sembrar.
            Transaccion::updateOrCreate(
                ['descripcion' => $descripcion],
                [
                    'user_id' => $usuario->id,
                    'tipo' => $tipo,
                    'categoria' => $categoria,
                    'monto' => number_format($monto, 2, '.', ''),
                    'fecha' => $fecha,
                ]
            );
        }
    }
}
