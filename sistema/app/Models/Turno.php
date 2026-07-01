<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'abreviatura', 'descripcion', 'user_id', 'estado'
    ];
  
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'turno_id');
    }
}
