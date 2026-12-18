<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders respetando el orden de las llaves foráneas.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AnimalSeeder::class,
            ProduccionSeeder::class,
            SaludSeeder::class,
            ReproduccionSeeder::class,
            FinanzasSeeder::class,
            ReporteSeeder::class,
        ]);
    }
}
