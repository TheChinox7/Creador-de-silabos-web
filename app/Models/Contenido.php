<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenido extends Model
{
    use HasFactory;
    protected $fillable = [
        'silabo_id',
        // 'unidad_id',
        'fechainicio',
        'horainicio',
        'horafin',
        'tema',
        'material',
        'horasdocencia',
        'horaspractica',
        'horasautonomas',
    ];
}
