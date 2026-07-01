<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Baneo;
use App\Models\Empleado;
use Carbon\Carbon;
use DataTables;
use Validator;

class BaneoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
   
    public function listar(Request $request)
    {       
        $query = Baneo::with(['empleado.identidad_documento','servicio_tipo']);
        return DataTables::of($query)->toJson();
    }

    public function nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'empleado_id' => 'required',
            'servicio_tipo_id' => 'required',  
            'fecha_inicio' => 'required',  
            'fecha_fin' => 'required|date'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $empleado = Empleado::where('asoc_tipo', 0)->where('id', $request->empleado_id)->first();//0:empleado

            if($empleado == null) {
                return response()->json(['message'=>'No se pudo encontrar el empleado'], 500);
            }  

            $nuevo_fecha_inicio = new Carbon($request->fecha_inicio);
            $nuevo_fecha_fin = new Carbon($request->fecha_fin);

            if($nuevo_fecha_inicio->gte($nuevo_fecha_fin)) {
                return response()->json(['message'=>'Fecha fin debe ser mayor que la fecha inicio'], 500);
            }

            $ahora = Carbon::now();  
            if($ahora->gt($nuevo_fecha_fin)) {
                return response()->json(['message'=>'La fecha fin debe ser posterior a la fecha actual (HOY).'], 500);
            } 

            //Existe algun baneo en ese rango de fechas
            $existe = Baneo::where('empleado_id', $empleado->id)
                    ->where('servicio_tipo_id', $request->servicio_tipo_id)
                    ->where(function($query) use ($request){
                        $query->where(function($query) use ($request){
                            $query->whereDate('fecha_inicio', '<=', $request->fecha_fin)
                                  ->whereDate('fecha_fin', '>=', $request->fecha_inicio);
                        });
                    })->count();

            if($existe > 0) {
                return response()->json(['message'=>'Ya existe una restriccion del tipo de servicio en ese rango de fechas'], 500);
            }

            $item = new Baneo;
            $item->empleado_id = $empleado->id;
            $item->servicio_tipo_id = $request->servicio_tipo_id;
            $item->fecha_inicio = $request->fecha_inicio;
            $item->fecha_fin = $request->fecha_fin;
            $item->observaciones = $request->observaciones;           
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
            'servicio_tipo_id' => 'required',  
            'fecha_inicio' => 'required',  
            'fecha_fin' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $item = Baneo::find($id);   

            if($item)
            {     
                $nuevo_fecha_inicio = new Carbon($request->fecha_inicio);
                $nuevo_fecha_fin = new Carbon($request->fecha_fin);

                if($nuevo_fecha_inicio->gte($nuevo_fecha_fin)) {
                    return response()->json(['message'=>'Fecha fin debe ser mayor que la fecha inicio'], 500);
                }

                $ahora = Carbon::now();  
                if($ahora->gt($nuevo_fecha_fin)) {
                    return response()->json(['message'=>'La fecha fin debe ser posterior a la fecha actual (HOY).'], 500);
                } 

                //Existe algun baneo en ese rango de fechas
                $existe = Baneo::where('empleado_id', $item->empleado_id)
                    ->where('servicio_tipo_id', $item->servicio_tipo_id)
                    ->where('id', '!=', $item->id)
                    ->where(function($query) use ($request){
                        $query->where(function($query) use ($request){
                            $query->whereDate('fecha_inicio', '<=', $request->fecha_fin)
                                  ->whereDate('fecha_fin', '>=', $request->fecha_inicio);
                        });
                    })->count();

                if($existe > 0) {
                    return response()->json(['message'=>'Ya existe una restriccion del tipo de servicio en ese rango de fechas'], 500);
                }   

                $item->servicio_tipo_id = $request->servicio_tipo_id;
                $item->fecha_inicio = $request->fecha_inicio;
                $item->fecha_fin = $request->fecha_fin;
                $item->observaciones = $request->observaciones;    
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
        $item = Baneo::find($id);
      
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
}
