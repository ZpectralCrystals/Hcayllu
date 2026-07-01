<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\Proveedor;
use App\Models\Empleado_hospedaje;
use Auth;
use Validator;
use DataTables;

class EmpleadoHospedajeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }  
    
    public function listar(Request $request)
    {
        $proyecto_id = $request->has('proyecto_id') ? $request->proyecto_id : 0;
        $categoria_id = $request->has('categoria_id') ? $request->categoria_id : 0;
        $guardiania_id = $request->has('guardiania_id') ? $request->guardiania_id : 0;
        $turno_id = $request->has('turno_id') ? $request->turno_id : 0;
        $asignado = $request->has('asignado') ? $request->asignado : 0;

        $query = Empleado::with([
            'identidad_documento',            
            'area',
            'categoria',
            'proyecto',
            'turno',
            'guardiania',
            'hospedajes.proveedor'
        ])->where('asoc_tipo', 0)->where('estado', 1);//0:empresa, 1:proveedor, 2:visitante

        if($proyecto_id != 0) {
            $query->where('proyecto_id', $proyecto_id);
        }

        if($categoria_id != 0) {
            $query->where('categoria_id', $categoria_id);
        }
        
        if($guardiania_id != 0) {
            $query->where('guardiania_id', $guardiania_id);
        }

        if($turno_id != 0) {
            $query->where('turno_id', $turno_id);
        }

        if($asignado != 0) {
            if($asignado == 1) {
                $query->has('hospedajes');
            } else {
                $query->doesntHave('hospedajes');
            }           
        }
        
        return DataTables::of($query)->toJson();
    } 

    public function nuevo(Request $request)
    {      
        $user = Auth::user();

        $validator = Validator::make($request->all(), [            
            'empleado_id' => 'required',          
            'proveedor_id' => 'required', 
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // Código HTTP 422 para errores de validación
        }

        $empleado = Empleado::where('asoc_tipo', 0)->where('id', $request->empleado_id)->first();//0:empresa
        $proveedor = Proveedor::where('servicio_tipo_id', 1)->where('id', $request->proveedor_id)->first();//1:hospedaje

        if($empleado == null) {
            return response()->json(['message' => 'No se encontro el empleado'], 404);
        }

        if($proveedor == null) {
            return response()->json(['message' => 'No se encontro el proveedor'], 404);
        }

        Empleado_hospedaje::where('empleado_id', $request->empleado_id)->delete();

        try 
        {    
            $item = new Empleado_hospedaje;
            $item->empleado_id = $request->empleado_id; 
            $item->proveedor_id = $request->proveedor_id; 
            $item->servicio_tipo_id = 1; //1:hospedaje
                                                  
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

    public function eliminar(Request $request, $id)
    {       
        try 
        {
            Empleado_hospedaje::where('empleado_id', $id)->delete();
           
            return response()->json(['message'=>'Eliminado correctamente'], 200);           
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }           
    }


}
