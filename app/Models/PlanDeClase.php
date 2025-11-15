<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanDeClase extends Model
{
    use HasFactory;
    protected $fillable = [
        'silabo_id',
        'numero_plan',
        'avance_plan',
        'fechadesde_plan',
        'fechahasta_plan',
        'hdoc_plan',
        'hpr_plan',
        'hau_plan',
        'htotal_plan',
        'titulouni_plan',
        'resultados_plan',
        'objetivos_plan',
        'contenido_plan',
        'estrategias_plan',
        'recursos_plan',
        'tecnica_plan',
        'instrumento_plan',
        'actindi_plan',
        'acticol_plan',
        'tiempo_plan',
        'fechapresentacion_plan',
        'metodologia_plan',
        'producto_plan',
        'bibliografia_plan',
        'webgrafia_plan',
        'docente_plan',
        'precidente_plan',
    ];
}
