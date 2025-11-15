<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hora extends Model
{
    use HasFactory;

    protected $fillable = [
        'silabo_id',
        'totalhorasdocencia',
        'totalhoraspractica',
        'totalhorasautonomas',
        'totalhorassilabo',
    ];
}
