<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    use HasFactory;

    public $incrementing = false;
    
    protected $fillable = [
        'id', 'nombre', 'titulo', 'descripcion', 'estado'
    ];

    public function submodulos()
    {
        return $this->hasMany(Submodulo::class, 'modulo_id');
    }

    public function privilegios()
    {
        return $this->hasMany(Privilegio::class, 'modulo_id');
    }
}
