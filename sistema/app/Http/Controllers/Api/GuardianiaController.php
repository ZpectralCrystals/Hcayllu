<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guardiania;
use App\Models\Guardiania_programacion;
use Carbon\Carbon;
use Validator;

class GuardianiaController extends Controller
{
    protected $letras = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function iniciar(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [              
            'fecha_inicio' => 'required',         
        ]);

        return response()->json(['message'=>'INGRESO MANUAL EN BASE DE DATOS'], 500);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $plazo = (int)config('app.plazo');//3  
        $ahora = Carbon::now();       
        $ahora_test = $ahora->copy()->addMonths($plazo);
        $inicio_test = new Carbon($request->fecha_inicio.' 00:00:00');        

        if($inicio_test->greaterThan($ahora_test)){
            return response()->json(['message'=>'Fecha inicio no puede ser mayor a 3 meses a partir de ahora'], 500);
        }

        $guardianias_existe = Guardiania::where('estado', 1)->count();
        if($guardianias_existe > 0){
            return response()->json(['message'=>'Ya existe guardias iniciadas'], 500);
        }

        try 
        {

            $guardianias = (int)config('app.guardianias');//3
            $intervalos = (int)config('app.intervalos');//7
            $inicio = new Carbon($request->fecha_inicio.' 00:00:00');

            for ($i=0; $i < $guardianias; $i++) {
                //
                $guardiania = new Guardiania;
                $guardiania->id = $i + 1;
                $guardiania->nombre = 'GUARDIA '.$this->letras[$i];
                $guardiania->abreviatura = $this->letras[$i];
                $guardiania->descripcion = 'GUARDIA '.$this->letras[$i];
                $guardiania->cantidad = $guardianias;
                $guardiania->intervalo = $intervalos;
                $guardiania->fecha_inicio =  $inicio->copy()->addDays($intervalos * $i);
                $guardiania->user_id = $user->id;
                $guardiania->estado = 1;
                $guardiania->save(); 
            }

            $this->programar_handler();

            return response()->json(['message'=>'Registrado correctamente'], 200);              
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function programar(Request $request)
    {
        $resultado = $this->programar_handler();
        if($resultado) {
            return response()->json(['message'=>'Registrado correctamente'], 200);    
        } else  {
            return response()->json(['message'=>'No se pudo generar la programacion'], 500);    
        }        
    }

    public function programar_handler() {

        $user = Auth::user();
        $guardianias = (int)config('app.guardianias');//3 dias
        $intervalos = (int)config('app.intervalos');//7 plazo
        $plazo = (int)config('app.plazo');//3   
        $guardiania_listado = Guardiania::where('estado', 1)->whereIn('id', [1,2,3])->get();//solo A, B, C

        if(count($guardiania_listado) == 0){
            return false;
        }
     
        //
        $ahora = Carbon::now();
        $programacion_limite = $ahora->copy()->addMonths($plazo);//programar haste 3 meses posterior a la fecha actual
        //
        foreach ($guardiania_listado as $guardiania) {

            $ultima_programacion = Guardiania_programacion::where('guardiania_id', $guardiania->id)->orderBy('id', 'desc')->first();  
            
            //PREVIO   
            $fecha_fin = $guardiania->fecha_inicio->copy()->subDays(1);//Si no hay programacion, entonces la fecha fin del ultimo se considera un día antes de la fecha inicio configurada (para que inicie de la fecha inicio)
            $asiste = 0;//Si no hay programacion, se considera 0 (lia libre) para que inicie desde 1 (laboral)
            if($ultima_programacion) {//Si hay programacion, entonces se considera los datos de la ultima programacion
                $fecha_fin = $ultima_programacion->fecha_fin;
                $asiste = $ultima_programacion->asiste;
            }

            //RECORREMOS
            while ($fecha_fin->lessThanOrEqualTo($programacion_limite)) {
                //SIGUIENTE
                $fecha_inicio = $fecha_fin->copy()->addDays(1);//fecha de inicio dia siguiente de la ultima programacion
                $asiste = ($asiste == 1 ? 0 : 1);//si la ultima fue asistio, entonces no asiste y viceversa
                $fecha_fin = ($asiste == 1 ? $fecha_inicio->copy()->addDays((($guardianias - 1) * $intervalos) - 1) : $fecha_inicio->copy()->addDays($intervalos - 1));//si asiste es intervalo laborado (14 dias) sino, es descanso (7 dias), se resta el dia actual (-1)
                //
                $guardiania_programacion = new Guardiania_programacion;
                $guardiania_programacion->guardiania_id = $guardiania->id;
                $guardiania_programacion->guardiania_estado_id = ($asiste == 1 ? 1 : 2);//(1:trabajo, 2:dia libre)
                $guardiania_programacion->fecha_inicio = $fecha_inicio;
                $guardiania_programacion->fecha_fin = $fecha_fin;
                $guardiania_programacion->asiste = $asiste;
                $guardiania_programacion->esperado = Guardiania_programacion::esperado($guardiania->fecha_inicio, $fecha_inicio, $fecha_fin, $asiste);
                $guardiania_programacion->user_id = $user->id;
                $guardiania_programacion->save();    
            }            
        }

        return true;        
    }
}
