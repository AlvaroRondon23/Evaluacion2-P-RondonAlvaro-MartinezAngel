<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rutina extends Model
{
    use HasFactory;

    // Campos obligatorios según el Enunciado 3
    protected $fillable = [
        'instructor_id', 
        'nombre_rutina', 
        'dias_semana', 
        'objetivo'
    ];

    // RELACIÓN: Una Rutina pertenece a un Instructor
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}