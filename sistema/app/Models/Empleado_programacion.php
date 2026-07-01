<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado_programacion extends Model
{
    use HasFactory;

    protected $table = 'empleado_programaciones';

    protected $fillable = [
        'empleado_id', 
        'asoc_tipo',        
        'guardiania_id',
        'guardiania_estado_id',
        'fecha_inicio',
        'fecha_fin', 
        'servicios',
        'asiste', 
        'esperado', 
        'user_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function marcaciones()
    {
        return $this->hasMany(Marcacion::class, 'empleado_programacion_id');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'empleado_programacion_id');
    }

    public function programacion_empleado_turnos()
    {
        return $this->hasMany(Programacion_empleado_turno::class, 'empleado_programacion_id');
    }

    public function guardiania()
    {
        return $this->belongsTo(Guardiania::class, 'guardiania_id');
    }

    public function guardiania_estado()
    {
        return $this->belongsTo(Guardiania_estado::class, 'guardiania_estado_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
