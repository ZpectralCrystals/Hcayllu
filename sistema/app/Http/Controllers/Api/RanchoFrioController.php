<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\Marcacion;
use App\Models\Empleado_programacion;

use Carbon\Carbon;
use Validator;
use Auth;
use DataTables;

class RanchoFrioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * LISTAR EMPLEADOS PARA REGISTRAR RANCHO FRIO
     */
    public function listar(Request $request)
    {   
        $sede_id = $request->has('sede_id') ? $request->sede_id : 0;
        $proyecto_id = $request->has('proyecto_id') ? $request->proyecto_id : 0;
        $categoria_id = $request->has('categoria_id') ? $request->categoria_id : 0;
        $programacion_estado = $request->has('programacion_estado') ? $request->programacion_estado : 0;
        $guardiania_id = $request->has('guardiania_id') ? $request->guardiania_id : 0;
        
        //0:empresa
        $query = Empleado::with([
            'identidad_documento',
            'departamento',           
            'sede',
            'area',
            'categoria',
            'proyecto',
            'turno',
            'guardiania',
            'ultima_programacion'
        ])->where('asoc_tipo', 0)->where('estado', 1);

        if($sede_id != 0) {
            $query->where('sede_id', $sede_id);
        }

        if($proyecto_id != 0) {
            $query->where('proyecto_id', $proyecto_id);
        }

        if($categoria_id != 0) {
            $query->where('categoria_id', $categoria_id);
        }

        if($guardiania_id != 0) {
            $query->where('guardiania_id', $guardiania_id);
        }

        /*
        if($programacion_estado != 0) {
            $esperado = (int)config('app.esperado');//1 mes
            $ampliarse = Carbon::now()->startOfDay()->addMonths($esperado);  

            if($programacion_estado == 1) {//YA PROGRAMADO HASTA AMPLIARSE
                $query->whereHas('programaciones', function ($query) use ($ampliarse) {
                    $query->where('fecha_fin', '>=', $ampliarse);
                });
            } elseif ($programacion_estado == 2) {//NO TIENE PROGRAMACION O ULTIMA PROGRAMACION FECHA FIN ES MENOR A AMPLIARSE
                $query->whereDoesntHave('programaciones', function ($query) use ($ampliarse) {
                    $query->whereDate('fecha_fin', '>=', $ampliarse);
                });              
            }
        }
        */

        return DataTables::of($query)->toJson();
    }

    /**
     * VISUALIZAR RANCHO FRIO
     */
    public function visualizar(Request $request) 
    {
        //rango de fechas
        $fecha_inicio = Carbon::parse($request->fecha_inicio)->startOfDay();
        $fecha_final = Carbon::parse($request->fecha_final)->endOfDay();

        //empleados seleccionados
        $empleados = $request->has('empleados') ? $request->empleados : [];

        //programacion de los empleados seleccionados
        $programaciones = Empleado_programacion::with(['programacion_empleado_turnos'])
            ->where('asiste', 1)
            ->whereIn('empleado_id', $empleados)
            ->where(function($query) use ($fecha_inicio, $fecha_final) {
                $query->where('fecha_inicio', '<=', $fecha_final)
                    ->where('fecha_fin', '>=', $fecha_inicio);
            })
            ->orderBy('fecha_inicio')
            ->get();

        //marcaciones
        $marcaciones = Marcacion::where('servicio_tipo_id', 2)//2:alimentacion
            ->whereIn('empleado_id', $empleados)
            ->whereBetween('fecha', [$fecha_inicio, $fecha_final])
            ->orderBy('fecha')
            ->get();
        

        return response()->json([
            'programaciones' => $programaciones, 
            'marcaciones' => $marcaciones
        ], 200);
    }

    /**
     * REGISTRAR RANCHO FRIO
     */
    public function nuevo(Request $request)
    {
        $validator = Validator::make($request->all(), [            
            'empleado_id' => 'required',                 
            'proveedor_id' => 'required',      
            'sede_id' => 'required',     
            'fecha' => 'required',
            'horario_id' => 'required',
            'estado' => 'required'   
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
       // return $request;
        try 
        { 
            $empleado = Empleado::where('id', $request->empleado_id)->first();
            if($empleado == null) {
                return response()->json(['message'=>'No se encontro el empleado'], 500);          
            }

            if($request->horario_id != 0) {
                $existe = Marcacion::where('empleado_id', $empleado->id)->whereDate('fecha', $request->fecha)->where('servicio_tipo_id', 2)->where('horario_id', $request->horario_id)->exists();
            } else {
                $existe = Marcacion::where('empleado_id', $empleado->id)->whereDate('fecha', $request->fecha)->where('servicio_tipo_id', 2)->whereNull('horario_id')->exists();
            }           

            if($existe) {   
                return response()->json(['message'=>'Ya existe una marcacion para el empleado en la fecha ingresada'], 500);          
            }
            
            $fecha_inicio = Carbon::parse($request->fecha)->addDays(1)->startOfDay();
            $fecha_fin = Carbon::parse($request->fecha)->startOfDay();
            
            $programacion = Empleado_programacion::where('empleado_id', $empleado->id) 
                            ->where('asiste', 1)
                            ->whereDate('fecha_inicio', '<=', $fecha_inicio)
                            ->whereDate('fecha_fin', '>=', $fecha_fin)
                            ->first();  
            
            $nuevo = new Marcacion;
            $nuevo->empleado_id = $empleado->id;
            $nuevo->empleado_programacion_id = $programacion ? $programacion->id : null;
            $nuevo->asoc_tipo =  $empleado->asoc_tipo;  
            $nuevo->servicio_tipo_id = 2;//2:alimentacion 
            $nuevo->proveedor_id = $request->proveedor_id != 0 ? $request->proveedor_id : null;
            $nuevo->sede_id = $request->sede_id;
            $nuevo->fecha = $request->fecha;
            $nuevo->observaciones = $request->observaciones;
            $nuevo->horario_id = $request->horario_id != 0 ? $request->horario_id : null;
            $nuevo->user_id = $user->id;
            $nuevo->estado = $request->estado;

            if($nuevo->save()) {
                return response()->json(['message'=>'Actualizado correctamente'], 200);
            }
            else {
                return response()->json(['message'=>'No se pudo actualizar'], 500);                
            }
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    /**
     * EDITAR RANCHO FRIO
     */
    public function modificar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [                          
            'proveedor_id' => 'required',      
            'sede_id' => 'required',
            'fecha' => 'required',
            'estado' => 'required'   
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
       // return $request;
        try 
        { 
            $item = Marcacion::find($id);
      
            if($item == null) {
                return response()->json(['message'=>'No se pudo encontrar'], 500);      
            } 
            
            $fecha_inicio = Carbon::parse($request->fecha)->addDays(1)->startOfDay();
            $fecha_fin = Carbon::parse($request->fecha)->startOfDay();
            
            $programacion = Empleado_programacion::where('empleado_id', $item->empleado_id) 
                            ->where('asiste', 1)
                            ->whereDate('fecha_inicio', '<=', $fecha_inicio)
                            ->whereDate('fecha_fin', '>=', $fecha_fin)
                            ->first();
                       
            $item->empleado_programacion_id = $programacion ? $programacion->id : null;
            $item->proveedor_id = $request->proveedor_id != 0 ? $request->proveedor_id : null;
            $item->sede_id = $request->sede_id;
            $item->fecha = $request->fecha;
            $item->observaciones = $request->observaciones;
            $item->user_id = $user->id;
            $item->estado = $request->estado;

            if($item->save()) {
                return response()->json(['message'=>'Actualizado correctamente'], 200);
            }
            else {
                return response()->json(['message'=>'No se pudo actualizar'], 500);                
            }
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    /**
     * ELIMINAR RANCHO FRIO
     */
    public function eliminar(Request $request, $id)
    {
        $item = Marcacion::find($id);
      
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
