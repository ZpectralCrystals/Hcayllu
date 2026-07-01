<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'servicio_tipo_id', 'nro_documento', 'razon_social', 'telefono', 'correo', 'web', 'direccion', 'user_id', 'estado'
    ];

    public function servicio_tipo()
    {
        return $this->belongsTo(Servicio_tipo::class, 'servicio_tipo_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'proveedor_id');
    }
    public function sedes()
    {
        return $this->hasMany(Sede::class, 'proveedor_id');
    }

}
