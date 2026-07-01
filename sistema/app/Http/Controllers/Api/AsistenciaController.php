<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asistencia;
use App\Models\Marcacion;
use App\Models\Empleado;
use App\Models\Empleado_programacion;
use Auth;
use Validator;
use DataTables;
use Carbon\Carbon;
use DateTime; 
use DateInterval;
use DatePeriod;

class AsistenciaController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }  

    public function listar(Request $request)
    {
        $proyecto_id = $request->has('proyecto_id') ?  $request->proyecto_id : 0;
        $sede_id = $request->has('sede_id') ?  $request->sede_id : 0;
        $empleado_id = $request->has('empleado_id') ?  $request->empleado_id : 0;

        $query = Empleado::with(['proyecto', 'sede', 'identidad_documento'])->where('asoc_tipo', 0)->where('estado', 1);
            
        if ($proyecto_id != 0) {
            $query->where('proyecto_id', $proyecto_id);
        }

        if ($sede_id != 0) {
            $query->where('sede_id', $sede_id);
        }

        if ($empleado_id != 0) {
            $query->where('id', $empleado_id);
        }    
        
        return DataTables::of($query)->toJson();
    }

    public function visualizar(Request $request, $id)
    {
        $ahora = Carbon::now();  
        $mes = $request->has('mes') ? $request->mes : $ahora->format('m');
        $year = $request->has('year') ? $request->year : $ahora->format('Y'); 
        
        $programaciones = Empleado_programacion::with('guardiania_estado')
                    ->where('empleado_id', $id)                    
                    ->where(function($query) use ($mes, $year){
                        $query->where(function($query) use ($mes, $year){
                            $query->whereMonth('fecha_inicio', $mes)->whereYear('fecha_inicio', $year);
                        })->orWhere(function ($query) use ($mes, $year) {
                            $query->whereMonth('fecha_fin', $mes)->whereYear('fecha_fin', $year);
                        });
                    })->get();  
                    
        $asistencias = Asistencia::with(['guardiania_estado','empleado_programacion'])
                        ->where('empleado_id', $id)  
                        ->whereMonth('fecha', $mes)->whereYear('fecha', $year)
                        ->get(); 

        return response()->json(['programaciones' => $programaciones, 'asistencias' => $asistencias], 200);       
    }

    public function nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [              
            'empleado_id' => 'required',
            'fecha' => 'required|date',  
            'guardiania_estado_id' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }        

        try 
        {            
            //hay una programacion (asiste) para el empleado en esa fecha
            $programacion = Empleado_programacion::where('empleado_id', $request->empleado_id)->where('asiste', 1)
                                                    ->where('fecha_inicio', '<=', $request->fecha)
                                                    ->where('fecha_fin', '>=', $request->fecha)
                                                    ->first();

            if($programacion == null) {
                return response()->json(['message'=>'No se encontro una programacion de trabajo para el empleado en la fecha ingresada.'], 500);      
            }

            $existe = Asistencia::whereDate('fecha', $request->fecha)->where('empleado_id', $request->empleado_id)->count();
            if($existe > 0) {
                return response()->json(['message'=>'Ya existe una asistencia en la fecha ingresada.'], 500);           
            }

            $item = new Asistencia;
            $item->empleado_id = $request->empleado_id;
            $item->fecha = $request->fecha;    
            $item->guardiania_estado_id = $request->guardiania_estado_id;
            $item->empleado_programacion_id = $programacion->id;
            $item->observaciones = $request->observaciones;
            $item->generado = 0;//0:ingreso manual
            $item->user_id = $user->id;  

            if($item->save())
                return response()->json(['message'=>'Registrado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo registrar'], 500);            
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function modificar(Request $request, $id)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'empleado_id' => 'required',           
            'guardiania_estado_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $item = Asistencia::find($id);   

            if($item)
            {     
                $item->guardiania_estado_id = $request->guardiania_estado_id;                
                $item->observaciones = $request->observaciones;
                $item->generado = 0;//0:ingreso manual
                $item->user_id = $user->id;  

                if($item->save())
                    return response()->json(['message'=>'Actualizado correctamente'], 200);
                else 
                    return response()->json(['message'=>'No se pudo actualizar'], 500);                
            }
            else
                return response()->json(['message'=>'No se pudo encontrar'], 500);
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function eliminar(Request $request, $id)
    {
        $item = Asistencia::find($id);
      
        if($item == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);
     
        try 
        {
            if($item->delete())
                return response()->json(['message'=>'Eliminado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo eliminar'], 500); 
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }        
    }

    public function calcular(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [   
            'fecha_inicio' => 'required|date',  
            'fecha_final' => 'required|date|after:fecha_inicio'           
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $ahora = Carbon::now()->startOfDay();
            $test_fecha_inicio = Carbon::parse($request->fecha_inicio)->startOfDay();
            $test_fecha_final = Carbon::parse($request->fecha_final)->startOfDay();

            //solo se puede generar hasta la fecha actual
            if($test_fecha_final->greaterThan($ahora)) {
                return response()->json(['message'=>'La fecha final no debe ser mayor o igual al dia actual (HOY).'], 500);
            }

            //existe maraciones dentro del rango (asistencia)
            $ultimo = Marcacion::whereNull('servicio_tipo_id')->orderBy('fecha', 'desc')->first();
            if($ultimo == null) {
                return response()->json(['message'=>'No existen marcaciones registradas dentro del rango.'], 500);
            } else {
                if($ultimo->fecha->lessThan($test_fecha_inicio)) {
                    return response()->json(['message'=>'No existen marcaciones registradas hasta dentro del rango (último: '.$ultimo->fecha->format('d/m/Y').').'], 500);
                }
            }

            //empleados de la empresa activos
            $empleados = Empleado::with(['proyecto', 'sede', 'identidad_documento'])->where('asoc_tipo', 0)->where('estado', 1)->get();

            $registros = 0;

            //recorremos los empleados
            foreach ($empleados as $empleado) {                

                $fecha_actual = Carbon::parse($request->fecha_inicio)->startOfDay();
                $fecha_final = Carbon::parse($request->fecha_final)->startOfDay();
     
                //eliminar las asistencias previamente calculadas automatico
                $records = Asistencia::where('empleado_id', $empleado->id)
                            ->whereDate('fecha', '>=', $fecha_actual->format('Y-m-d'))
                            ->whereDate('fecha', '<=', $fecha_final->format('Y-m-d'))
                            ->where('generado', 1)->delete();

                //recorremos el rango de fechas
                while ($fecha_actual->lessThanOrEqualTo($fecha_final)) {

                    //hay una programacion para el empleado en esa fecha
                    $programacion = Empleado_programacion::where('empleado_id', $empleado->id)//->where('asiste', 1)
                                    ->where('fecha_inicio', '<=', $fecha_actual)
                                    ->where('fecha_fin', '>=', $fecha_actual)
                                    ->first();

                    if($programacion != null) {

                        if($programacion->asiste == 1) {

                            //verificamos ya si exite una asistencia ingresado manualmente
                            $asistencia_existe = Asistencia::where('empleado_id', $empleado->id)->whereDate('fecha', '=', $fecha_actual->format('Y-m-d'))->first();

                            if($asistencia_existe == null){
                                //verificamos que tenga una marcacion de asistencia para el dia
                                $marcacion = Marcacion::whereNull('servicio_tipo_id')->where('empleado_id', $empleado->id)->whereDate('fecha', '=', $fecha_actual->format('Y-m-d'))->first();
                                                                
                                $item = new Asistencia;
                                $item->empleado_id = $empleado->id;
                                $item->fecha = $fecha_actual;
                                $item->guardiania_estado_id = ($marcacion != null ? 1 : 9);//1:asiste, 9:falta
                                $item->empleado_programacion_id = $programacion->id;  
                                $item->generado = 1;
                                $item->observaciones = "GENERADO DE CALCULO, MARCACION ID: ".($marcacion != null ? $marcacion->id : 'NONE');
                                $item->save();

                                $registros++;
                            }

                        } else {

                            //registramos dia libre lo que no este dentro del turno
                            $item = new Asistencia;
                            $item->empleado_id = $empleado->id;
                            $item->fecha = $fecha_actual;
                            $item->guardiania_estado_id = 2;//2:DIA LIBRE
                            $item->empleado_programacion_id = $programacion->id;  
                            $item->generado = 1;
                            $item->save();

                            $registros++;
                        }
                    }

                    $fecha_actual = $fecha_actual->copy()->addDays(1); 
                }
            }

            return response()->json(['message'=>'Registrado correctamente: '.$registros.' registros'], 200); 
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        } 
    }
}
