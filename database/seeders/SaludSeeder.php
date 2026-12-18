<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\RegistroMedico;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class SaludSeeder extends Seeder
{
    public function run(): void
    {
        $animales = Animal::query()->orderBy('id')->get();
        $veterinarios = User::query()
            ->where('role', 'veterinario')
            ->orderBy('email')
            ->get();

        if ($animales->isEmpty() || $veterinarios->isEmpty()) {
            throw new RuntimeException('SaludSeeder requiere animales y usuarios con role "veterinario".');
        }

        $registros = [
            ['categoria' => 'vacuna',     'diagnostico' => 'Vacunación clostridial preventiva del lote y registro de refuerzo.',                                  'costo' => 1850],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Mastitis clínica leve: tratamiento intramamario y seguimiento de producción.',                    'costo' => 1250],
            ['categoria' => 'revision',   'diagnostico' => 'Revisión general de condición corporal y evaluación de mucosas.',                                   'costo' => 450],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Desparasitación por carga parasitaria elevada detectada en revisión.',                              'costo' => 980],
            ['categoria' => 'vacuna',     'diagnostico' => 'Refuerzo de vacuna respiratoria para animales adultos.',                                            'costo' => 1420],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Metritis posparto: limpieza uterina y tratamiento indicado por veterinario.',                       'costo' => 1680],
            ['categoria' => 'revision',   'diagnostico' => 'Recorte funcional de pezuñas y evaluación de aplomos.',                                             'costo' => 760],
            ['categoria' => 'revision',   'diagnostico' => 'Diagnóstico reproductivo por palpación y evaluación de útero.',                                     'costo' => 620],
            ['categoria' => 'vacuna',     'diagnostico' => 'Aplicación de vacuna contra enfermedades reproductivas al hato adulto.',                            'costo' => 2350],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Neumonía bovina: evaluación respiratoria y tratamiento veterinario.',                               'costo' => 2150],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Diarrea neonatal: hidratación oral y vigilancia del becerro.',                                      'costo' => 690],
            ['categoria' => 'revision',   'diagnostico' => 'Revisión de glándula mamaria y prueba de California Mastitis Test.',                                'costo' => 540],
            ['categoria' => 'vacuna',     'diagnostico' => 'Vacunación preventiva del lote de becerros conforme al calendario sanitario.',                      'costo' => 1280],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Cojera por lesión superficial: limpieza, curación y vendaje.',                                      'costo' => 870],
            ['categoria' => 'revision',   'diagnostico' => 'Evaluación de recuperación posparto y revisión de involución uterina.',                             'costo' => 590],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Hipocalcemia leve: evaluación metabólica y suplementación mineral.',                                'costo' => 1450],
            ['categoria' => 'vacuna',     'diagnostico' => 'Refuerzo de vacuna contra clostridiosis para animales de reemplazo.',                                'costo' => 1160],
            ['categoria' => 'revision',   'diagnostico' => 'Inspección de piel y búsqueda de ectoparásitos en animal adulto.',                                   'costo' => 430],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Retención de placenta: seguimiento clínico y control de temperatura.',                               'costo' => 1320],
            ['categoria' => 'vacuna',     'diagnostico' => 'Aplicación de vacuna preventiva al lote de vacas en ordeña.',                                       'costo' => 1980],
            ['categoria' => 'revision',   'diagnostico' => 'Examen físico por disminución de apetito y observación de rumia.',                                  'costo' => 520],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Dermatitis interdigital: lavado, desinfección y control de humedad.',                                'costo' => 940],
            ['categoria' => 'vacuna',     'diagnostico' => 'Vacunación de becerros contra enfermedades respiratorias.',                                         'costo' => 1540],
            ['categoria' => 'revision',   'diagnostico' => 'Revisión preventiva de toro reproductor y evaluación locomotora.',                                  'costo' => 680],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Mastitis subclínica: seguimiento de células somáticas y protocolo de higiene.',                     'costo' => 1180],
            ['categoria' => 'revision',   'diagnostico' => 'Revisión de aptitud reproductiva del lote de vaquillas.',                                            'costo' => 890],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Indigestión leve: ajuste de dieta y vigilancia de consumo.',                                        'costo' => 730],
            ['categoria' => 'vacuna',     'diagnostico' => 'Refuerzo sanitario del lote de reemplazos.',                                                        'costo' => 1340],
            ['categoria' => 'revision',   'diagnostico' => 'Evaluación de condición corporal previa al periodo de secado.',                                    'costo' => 570],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Conjuntivitis leve: limpieza ocular y tratamiento local.',                                           'costo' => 610],
            ['categoria' => 'vacuna',     'diagnostico' => 'Aplicación de vacuna preventiva a animales recién incorporados.',                                   'costo' => 1720],
            ['categoria' => 'revision',   'diagnostico' => 'Revisión clínica de seguimiento posterior a tratamiento digestivo.',                               'costo' => 490],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Anaplasmosis sospechada: valoración clínica y toma de muestra.',                                    'costo' => 2450],
            ['categoria' => 'vacuna',     'diagnostico' => 'Vacunación programada del lote de becerras de reemplazo.',                                           'costo' => 1490],
            ['categoria' => 'revision',   'diagnostico' => 'Evaluación de ubre y revisión de rutina de ordeña.',                                                'costo' => 510],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Fiebre posparto: monitoreo de temperatura y respuesta al tratamiento.',                            'costo' => 1580],
            ['categoria' => 'vacuna',     'diagnostico' => 'Refuerzo de calendario sanitario para el hato adulto.',                                             'costo' => 2240],
            ['categoria' => 'revision',   'diagnostico' => 'Revisión preventiva de becerros y pesaje de control.',                                               'costo' => 640],
            ['categoria' => 'enfermedad', 'diagnostico' => 'Lesión cutánea superficial: limpieza y aplicación de antiséptico.',                                 'costo' => 560],
            ['categoria' => 'revision',   'diagnostico' => 'Inspección sanitaria general del lote antes de traslado.',                                          'costo' => 780],
        ];

        $lotes = [
            'Todo el hato adulto',
            'Lote Becerros',
            'Vacas en ordeña',
            'Lote de reemplazos',
        ];

        foreach ($registros as $index => $registro) {
            // 24 completados, 8 activos y 8 programados.
            if ($index < 24) {
                $estado = 'completado';
                $fecha = Carbon::now()->subDays(5 + (($index * 7) % 175));
            } elseif ($index < 32) {
                $estado = 'activo';
                $fecha = Carbon::now()->subDays(($index * 3) % 10);
            } else {
                $estado = 'programado';
                $fecha = Carbon::now()->addDays(1 + ($index % 30));
            }

            $esLote = $index % 4 === 0;
            $animal = $esLote ? null : $animales[($index * 7) % $animales->count()];
            $veterinario = $veterinarios[$index % $veterinarios->count()];

            // El diagnóstico funciona como clave natural estable para evitar duplicados al reseedear.
            RegistroMedico::updateOrCreate(
                ['diagnostico_tratamiento' => $registro['diagnostico']],
                [
                    'animal_id' => $animal?->id,
                    'lote_nombre' => $esLote ? $lotes[intdiv($index, 4) % count($lotes)] : null,
                    'user_id' => $veterinario->id,
                    'fecha' => $fecha->toDateString(),
                    'categoria' => $registro['categoria'],
                    'estado' => $estado,
                    'veterinario' => $veterinario->name,
                    'costo' => number_format($registro['costo'], 2, '.', ''),
                ]
            );
        }
    }
}
