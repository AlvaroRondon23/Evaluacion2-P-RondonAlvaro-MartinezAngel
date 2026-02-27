<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Instructor extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si sigue el estándar, pero mejor ponerlo)
    protected $table = 'instructores';

    // Campos que permitimos llenar desde el formulario
    protected $fillable = ['nombre'];

    // RELACIÓN: Un Instructor tiene muchas Rutinas
    public function rutinas()
    {
        return $this->hasMany(Rutina::class);
    }
}