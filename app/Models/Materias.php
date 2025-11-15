<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materias extends Model
{
    use HasFactory;

    protected $fillable = [
        'namemateria',
        'codigomateria',
        'horastotales',
        'carrera_id',
        'campo_id',
        'unidad_id',
        'descripcionmateria',
        'objetivosmateria',
        'resultadosmateria',
        'estado',
    ];
}
