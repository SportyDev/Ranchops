<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroMedico extends Model
{
    use HasFactory;

    protected $table = 'registros_medicos';

    protected $fillable = [
        'animal_id',
        'lote_nombre',
        'user_id',
        'fecha',
        'categoria',
        'diagnostico_tratamiento',
        'estado',
        'veterinario',
        'costo',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'costo' => 'decimal:2',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'animal_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
