<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodosParalelos extends Model
{
    use HasFactory;

    protected $fillable = [
        'periodo_id',
        'paralelo_id',
        'estado',
    ];
}
