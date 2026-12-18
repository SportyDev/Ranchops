<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reproduccion extends Model
{
    use HasFactory;

    protected $table = 'reproducciones';

    protected $fillable = [
        'animal_id',
        'user_id',
        'fecha_servicio',
        'metodo',
        'toro_semen',
        'estado',
        'fecha_parto_estimada',
    ];

    protected function casts(): array
    {
        return [
            'fecha_servicio' => 'date',
            'fecha_parto_estimada' => 'date',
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
