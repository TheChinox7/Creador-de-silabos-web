<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corequisitos extends Model
{
    use HasFactory;

    protected $fillable = [
        'silabo_id',
        'materia_id',
    ];
}
