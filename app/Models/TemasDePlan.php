<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemasDePlan extends Model
{
    use HasFactory;
    protected $fillable = [
        'contenido_id',
        'plan_id',
    ];
}
