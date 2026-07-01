<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardiania extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = [
        'id', 'nombre', 'abreviatura', 'descripcion', 'cantidad', 'intervalo', 'fecha_inicio', 'user_id', 'estado'
    ];    

    protected $casts = [
        'fecha_inicio' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function programaciones()
    {
        return $this->hasMany(Guardiania_programacion::class, 'guardiania_id');
    }

    public function ultima_programacion()
    {
        return $this->hasOne(Guardiania_programacion::class, 'guardiania_id')->latest('id');
    }

}
