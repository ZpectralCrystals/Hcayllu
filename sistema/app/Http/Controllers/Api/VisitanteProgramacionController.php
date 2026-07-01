<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\Empleado_programacion;
use Carbon\Carbon;
use Validator;
use Auth;
use DataTables;

class VisitanteProgramacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function listar(Request $request)
    {                 
        // 2:visitante
        $query = Empleado::with(['ultima_programacion'])->where('asoc_tipo', 2)->where('estado', 1);  
        return DataTables::of($query)->toJson();
    }

    public function visualizar(Request $request, $id)
    {
        $ahora = Carbon::now();  
        $mes = $request->has('mes') ? $request->mes : $ahora->format('m');
        $year = $request->has('year') ? $request->year : $ahora->format('Y'); 
        
        $programacion = Empleado_programacion::with('guardiania_estado')
                    ->where('empleado_id', $id)->where('asoc_tipo', 2)                    
                    ->where(function($query) use ($mes, $year){
                        $query->where(function($query) use ($mes, $year){
                            $query->whereMonth('fecha_inicio', $mes)->whereYear('fecha_inicio', $year);
                        })->orWhere(function ($query) use ($mes, $year) {
                            $query->whereMonth('fecha_fin', $mes)->whereYear('fecha_fin', $year);
                        });
                    })->get();    

        return response()->json($programacion, 200);
    }

    public function nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'empleado_id' => 'required',           
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'servicios' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $empleado = Empleado::where('asoc_tipo', 2)->where('id', $request->empleado_id)->first();//2:visitante

            if($empleado == null) {
                return response()->json(['message'=>'No se pudo encontrar el empleado'], 500);
            }  

            $nuevo_fecha_inicio = new Carbon($request->fecha_inicio);
            $nuevo_fecha_fin = new Carbon($request->fecha_fin);

            if($nuevo_fecha_inicio->greaterThan($nuevo_fecha_fin)) {
                return response()->json(['message'=>'Fecha fin debe ser mayor que la fecha inicio'], 500);
            }

            $ahora = Carbon::now();  
            //if($ahora->gt($nuevo_fecha_fin)) {
            //    return response()->json(['message'=>'La nueva programación de actividades debe ser posterior a la fecha actual (HOY).'], 500);
            //} 

            //Existe alguna programacion en ese rango de fechas
            $existe = Empleado_programacion::where('asoc_tipo', 2)
                    ->where('empleado_id', $empleado->id)
                    ->where(function($query) use ($request){
                        $query->where(function($query) use ($request){
                            $query->whereDate('fecha_inicio', '<=', $request->fecha_fin)
                                  ->whereDate('fecha_fin', '>=', $request->fecha_inicio);
                        });
                    })->count();

            if($existe > 0) {
                return response()->json(['message'=>'Ya existe una programacion en ese rango de fechas'], 500);
            }             

            $item = new Empleado_programacion;
            $item->empleado_id = $empleado->id;
            $item->asoc_tipo = 2;//2:visitante
            $item->guardiania_estado_id = 1;//1:trabajo
            $item->fecha_inicio = $request->fecha_inicio;
            $item->fecha_fin = $request->fecha_fin;
            $item->servicios = $request->servicios;
            $item->asiste = 1;         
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

    public function obtener(Request $request, $id)
    {
        $programacion = Empleado_programacion::with(['empleado'])->where('asoc_tipo', 2)->find($id);
        return response()->json($programacion, 200);
    }

    public function reprogramar(Request $request, $id)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'servicios' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $item = Empleado_programacion::withCount('marcaciones')->where('asoc_tipo', 2)->find($id);   

            if($item)
            {
                $nueva_fecha_inicio = new Carbon($request->fecha_inicio);
                $nueva_fecha_fin = new Carbon($request->fecha_fin);

                if($nueva_fecha_inicio->gte($nueva_fecha_fin)) {
                    return response()->json(['message'=>'Fecha fin debe ser mayor que la fecha inicio'], 500);
                }

                $ahora = Carbon::now();  
                //if($ahora->gt($item->fecha_fin)) {
                //    return response()->json(['message'=>'Se ha pasado la fecha máxima para poder reprogramar las actividades (HOY).'], 500);
                //}   
                
                //Existe alguna programacion en ese rango de fechas
                $existe = Empleado_programacion::where('asoc_tipo', 2)
                        ->where('empleado_id', $item->empleado_id)
                        ->where('id', '!=', $item->id)
                        ->where(function($query) use ($nueva_fecha_inicio, $nueva_fecha_fin){
                            $query->where(function($query) use ($nueva_fecha_inicio, $nueva_fecha_fin){
                                $query->whereDate('fecha_inicio', '<=', $nueva_fecha_fin)
                                      ->whereDate('fecha_fin', '>=', $nueva_fecha_inicio);
                            });
                        })->count();

                if($existe > 0) {
                    return response()->json(['message'=>'Ya existe una programacion en ese rango de fechas'], 500);
                }
              
                $item->fecha_inicio = $request->fecha_inicio;
                $item->fecha_fin = $request->fecha_fin;
                $item->servicios = $request->servicios;       
                $item->user_id = $user->id;

                if($item->save()){ 
                    return response()->json(['message'=>'Actualizado correctamente'], 200);
                }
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
        $item = Empleado_programacion::where('asoc_tipo', 2)->find($id);   

        if($item == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);

        //$ahora = Carbon::now();  
        //if($ahora->gt($item->fecha_fin)) {
        //    return response()->json(['message'=>'Se ha pasado la fecha máxima para poder eliminar las actividades (HOY).'], 500);
        //} 

        //if($item->marcaciones_count > 0)
        //    return response()->json(['message'=>'La programacion ya presenta marcaciones'], 500);
        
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


}
