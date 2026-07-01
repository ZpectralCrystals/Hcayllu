<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'asoc_tipo',
        'proveedor_id',
        'identidad_documento_id',
        'nro_documento',
        'nombre',
        'apaterno',
        'amaterno',
        'telefono',
        'tel_referencia',
        'correo',
        'departamento_id',
        'provincia_id',
        'distrito_id',
        'direccion',
        'dir_referencia',
        'sexo',
        'civil',
        'nacimiento',
        'proyecto_id',
        'sede_id',
        'area_id',
        'categoria_id',
        'cargo',
        'turno_id',
        'guardiania_id',
        'fecha_inicio',
        'fecha_fin',
        'user_id',
        'estado',
    ];    

    protected $casts = [
        'nacimiento' => 'datetime',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    } 

    public function identidad_documento()
    {
        return $this->belongsTo(Identidad_documento::class, 'identidad_documento_id');
    }    

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function provincia()
    {
        return $this->belongsTo(Provincia::class, 'provincia_id');
    }

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'distrito_id');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }
    
    public function guardiania()
    {
        return $this->belongsTo(Guardiania::class, 'guardiania_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'empleado_id');
    }

    public function programaciones()
    {
        return $this->hasMany(Empleado_programacion::class, 'empleado_id');
    }

    public function ultima_programacion()
    {
        return $this->hasOne(Empleado_programacion::class, 'empleado_id')->latest('fecha_fin');
    }

    public function hospedajes()
    {
        return $this->hasMany(Empleado_hospedaje::class, 'empleado_id');
    }


}
