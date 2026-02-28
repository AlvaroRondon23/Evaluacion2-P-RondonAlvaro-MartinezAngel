<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rutina extends Model
{
    use HasFactory;

    protected $fillable = [
        'instructor_id', 
        'nombre_rutina', 
        'dias_semana', 
        'objetivo'
    ];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}