<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardiania_programacion extends Model
{
    use HasFactory;

    protected $table = 'guardiania_programaciones';

    protected $fillable = [
        'guardiania_id', 'guardiania_estado_id', 'fecha_inicio', 'fecha_fin', 'asiste', 'esperado', 'user_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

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

    static function esperado($fecha_guardiania, $fecha_inicio, $fecha_fin, $asiste)
    {        
        $guardianias = (int)config('app.guardianias');//3 dias
        $intervalos = (int)config('app.intervalos');//7 plazo / descanso
        $laborado = ($guardianias - 1) * $intervalos;//14 dias
        $completo = $laborado + $intervalos;// 21       

        $guardiania_timestamp = strtotime($fecha_guardiania);//fecha de inicio calculo (guardiania)
        $inicio_timestamp = strtotime($fecha_inicio);//fecha de inicio de programacion
        $fin_timestamp = strtotime($fecha_fin);

        // Validar que la fecha a verificar es posterior o igual a la fecha inicial
        if ($inicio_timestamp < $guardiania_timestamp) {
            return 0; // Está fuera del intervalo porque es anterior
        }
       
        if($asiste == 1) {//Labora
            //Perido de labor fecha inicio es igual a la fecha de inicio de guardiania
            if($inicio_timestamp == $guardiania_timestamp) {
                return 1;
            }
            
            $dif_day_fin = (($fin_timestamp - $guardiania_timestamp) / (60 * 60 * 24)) + $intervalos + 1;// Calcular la diferencia en días del inicio del periodo con el inicio de la guardiania
            $fin_check = $dif_day_fin % $completo === 0;//Comprobar si la diferencia en días es múltiplo de completo 

            $dif_day_periodo = (($fin_timestamp - $inicio_timestamp) / (60 * 60 * 24)) + 1;//calculamos el numero dias del periodo
            $periodo_check = $dif_day_periodo == $laborado;//Si el numero de dias concuerda con el periodo de laborado  

        } else {//descanso

            $dif_day_fin = (($fin_timestamp - $guardiania_timestamp) / (60 * 60 * 24)) + 1;// Calcular la diferencia en días del fin del periodo con el inicio de la guardiania
            $fin_check = $dif_day_fin % $completo === 0;//Comprobar si la diferencia en días es múltiplo de completo            

            $dif_day_periodo = (($fin_timestamp - $inicio_timestamp) / (60 * 60 * 24)) + 1;//calculamos el numero dias del periodo
            $periodo_check = $dif_day_periodo == $intervalos;//Si el numero de dias concuerda con el periodo de laborado 
        }

        return ($fin_check && $periodo_check) ? 1 : 0;        
    }

}
