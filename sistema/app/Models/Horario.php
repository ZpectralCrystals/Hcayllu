<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $fillable = [
        'turno_id', 'servicio_tipo_id', 'nombre', 'abreviatura', 'descripcion', 'hora_inicio', 'hora_fin', 'user_id', 'estado'
    ];

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    public function servicio_tipo()
    {
        return $this->belongsTo(Servicio_tipo::class, 'servicio_tipo_id');
    }
}
