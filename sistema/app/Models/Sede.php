<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    use HasFactory;

    protected $fillable = [
        'asoc_tipo', 'proveedor_id', 'nombre', 'abreviatura', 'descripcion', 'departamento_id', 'provincia_id', 'distrito_id', 'direccion', 'dir_referencia', 'user_id', 'estado'
    ];    

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'sede_id');
    }
    
}
