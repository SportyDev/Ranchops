<?php

namespace Database\Seeders;

use App\Models\Animal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        // edad_meses se convierte a fecha_nacimiento relativa al día de ejecución.
        $animales = [
            // Hembras en ordeña (18)
            ['nombre' => 'Lucero',     'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 48],
            ['nombre' => 'Canela',     'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 42],
            ['nombre' => 'Paloma',     'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 54],
            ['nombre' => 'Estrella',   'raza' => 'Suizo',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 38],
            ['nombre' => 'Azucena',    'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 60],
            ['nombre' => 'Lupita',     'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 44],
            ['nombre' => 'Morena',     'raza' => 'Cruza',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 50],
            ['nombre' => 'Chabela',    'raza' => 'Suizo',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 36],
            ['nombre' => 'Rosita',     'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 58],
            ['nombre' => 'Nube',       'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 40],
            ['nombre' => 'Bonita',     'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 46],
            ['nombre' => 'Mariposa',   'raza' => 'Cruza',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 52],
            ['nombre' => 'Reina',      'raza' => 'Suizo',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 62],
            ['nombre' => 'Perlita',    'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 34],
            ['nombre' => 'Sol',        'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 56],
            ['nombre' => 'Manchitas',  'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 43],
            ['nombre' => 'Gitana',     'raza' => 'Cruza',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 48],
            ['nombre' => 'Milagro',    'raza' => 'Suizo',     'sexo' => 'hembra', 'estado' => 'En Ordeña', 'edad_meses' => 39],

            // Hembras gestantes (5)
            ['nombre' => 'Flor',       'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'Gestante',  'edad_meses' => 46],
            ['nombre' => 'Chaparra',   'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'Gestante',  'edad_meses' => 39],
            ['nombre' => 'Victoria',   'raza' => 'Suizo',     'sexo' => 'hembra', 'estado' => 'Gestante',  'edad_meses' => 53],
            ['nombre' => 'Dalia',      'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'Gestante',  'edad_meses' => 35],
            ['nombre' => 'Miel',       'raza' => 'Cruza',     'sexo' => 'hembra', 'estado' => 'Gestante',  'edad_meses' => 42],

            // Hembras secas (4)
            ['nombre' => 'Brisa',      'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'Seca',      'edad_meses' => 65],
            ['nombre' => 'Jimena',     'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'Seca',      'edad_meses' => 59],
            ['nombre' => 'Catrina',    'raza' => 'Suizo',     'sexo' => 'hembra', 'estado' => 'Seca',      'edad_meses' => 72],
            ['nombre' => 'Azalea',     'raza' => 'Cruza',     'sexo' => 'hembra', 'estado' => 'Seca',      'edad_meses' => 61],

            // Hembras lactantes (3) y becerras (2)
            ['nombre' => 'Chiquis',    'raza' => 'Cruza',     'sexo' => 'hembra', 'estado' => 'Lactante',  'edad_meses' => 4],
            ['nombre' => 'Frida',      'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'Lactante',  'edad_meses' => 3],
            ['nombre' => 'Mora',       'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'Lactante',  'edad_meses' => 5],
            ['nombre' => 'Valentina',  'raza' => 'Holstein',  'sexo' => 'hembra', 'estado' => 'Becerro/a', 'edad_meses' => 7],
            ['nombre' => 'Pepita',     'raza' => 'Jersey',    'sexo' => 'hembra', 'estado' => 'Becerro/a', 'edad_meses' => 6],

            // Machos reproductores (5)
            ['nombre' => 'Centauro',   'raza' => 'Brahman',   'sexo' => 'macho',  'estado' => 'Toro',      'edad_meses' => 60],
            ['nombre' => 'Relámpago',  'raza' => 'Charolais', 'sexo' => 'macho',  'estado' => 'Toro',      'edad_meses' => 48],
            ['nombre' => 'Sultán',     'raza' => 'Angus',     'sexo' => 'macho',  'estado' => 'Toro',      'edad_meses' => 66],
            ['nombre' => 'Bravo',      'raza' => 'Brahman',   'sexo' => 'macho',  'estado' => 'Toro',      'edad_meses' => 54],
            ['nombre' => 'Torito',     'raza' => 'Suizo',     'sexo' => 'macho',  'estado' => 'Toro',      'edad_meses' => 42],

            // Machos becerros (8)
            ['nombre' => 'Pablito',    'raza' => 'Brahman',   'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 8],
            ['nombre' => 'Güero',      'raza' => 'Angus',     'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 5],
            ['nombre' => 'Manolo',     'raza' => 'Charolais', 'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 7],
            ['nombre' => 'Copal',      'raza' => 'Cruza',     'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 4],
            ['nombre' => 'Balam',      'raza' => 'Brahman',   'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 9],
            ['nombre' => 'Chato',      'raza' => 'Angus',     'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 6],
            ['nombre' => 'Tizón',      'raza' => 'Charolais', 'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 5],
            ['nombre' => 'Rayo',       'raza' => 'Cruza',     'sexo' => 'macho',  'estado' => 'Becerro/a', 'edad_meses' => 3],
        ];

        foreach ($animales as $index => $animal) {
            // 15 aretes por año: SF-2024-001 ... SF-2026-015.
            $year = 2024 + intdiv($index, 15);
            $sequence = ($index % 15) + 1;
            $arete = sprintf('SF-%d-%03d', $year, $sequence);

            Animal::firstOrCreate(
                ['arete' => $arete],
                [
                    'foto' => null,
                    'nombre' => $animal['nombre'],
                    'raza' => $animal['raza'],
                    'sexo' => $animal['sexo'],
                    'fecha_nacimiento' => Carbon::now()
                        ->subMonths($animal['edad_meses'])
                        ->toDateString(),
                    'estado' => $animal['estado'],
                ]
            );
        }
    }
}
