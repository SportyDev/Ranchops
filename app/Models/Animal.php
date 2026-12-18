<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasFactory;

    protected $table = 'animales';

    protected $fillable = [
        'arete',
        'foto',
        'nombre',
        'raza',
        'sexo',
        'fecha_nacimiento',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function producciones(): HasMany
    {
        return $this->hasMany(Produccion::class, 'animal_id');
    }

    public function reproducciones(): HasMany
    {
        return $this->hasMany(Reproduccion::class, 'animal_id');
    }

    public function registrosMedicos(): HasMany
    {
        return $this->hasMany(RegistroMedico::class, 'animal_id');
    }
}
