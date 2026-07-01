<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programacion_empleado_turno extends Model
{
    use HasFactory;

    protected $fillable = [
        'empleado_programacion_id', 
        'turno_id',        
        'fecha_inicio',
        'fecha_fin',       
        'user_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function empleado_programacion()
    {
        return $this->belongsTo(Empleado_programacion::class, 'empleado_programacion_id');
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

}
