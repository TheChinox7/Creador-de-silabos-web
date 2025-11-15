<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Silabos extends Model
{
    use HasFactory;
    protected $fillable = [
        'ciclo_id',
        'usuario_id',
        'materia_id',
        'periodo_id',
        'jornada_id',
        'diasalasemana',
        'estado',
    ];
}
