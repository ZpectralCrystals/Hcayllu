<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proveedor;
use Validator;
use Auth;
use DataTables;
class ProveedorController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
   
    public function listar(Request $request)
    {
        $servicio_tipo_id = $request->has('servicio_tipo_id') ? $request->servicio_tipo_id : 0;
        
        $query = Proveedor::with(['servicio_tipo'])
        ->withCount('empleados')->withCount('sedes');
        if($servicio_tipo_id != 0) {
            $query->where('servicio_tipo_id', $servicio_tipo_id);
        }
        return DataTables::of($query)->toJson();
    }
    public function nuevo(Request $request)
    {
        $validator = Validator::make($request->all(), [            
            'servicio_clase_id' => 'required',          
            'razon_social' => 'required',          
        ]);
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }
        $user = Auth::user();
       // return $request;
        try 
        {    
            $item=new Proveedor;
            $item->servicio_tipo_id=$request->servicio_clase_id; 
            $item->nro_documento=$request->nro_documento; 
            $item->razon_social=$request->razon_social; 
            $item->telefono=$request->telefono; 
            $item->correo=$request->correo; 
            $item->web=$request->web; 
            $item->direccion=$request->direccion; 
            $item->user_id=$user->id; 
            $item->estado= $request->estado;                                           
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
    public function modificar(Request $request,$id)
    {
        $validator = Validator::make($request->all(), [            
            'servicio_clase_id' => 'required',          
            'razon_social' => 'required',          
        ]);
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }
        $user = Auth::user();
       // return $request;
       $item=Proveedor::find($id);
       if (!$item) {
           return response()->json(['message' => 'Proveedor no encontrado'], 404);
       }
        try 
        {    
            $item->servicio_tipo_id=$request->servicio_clase_id; 
            $item->nro_documento=$request->nro_documento; 
            $item->razon_social=$request->razon_social; 
            $item->telefono=$request->telefono; 
            $item->correo=$request->correo; 
            $item->web=$request->web; 
            $item->direccion=$request->direccion; 
            $item->user_id=$user->id;                                            
            $item->estado= $request->estado;                                           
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
        $item = Proveedor::withCount(['empleados','sedes'])->find($id);             
        if($item == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);
        if($item->empleados_count > 0)
            return response()->json(['message'=>'El proveedor tiene empleados registrados.'], 500);        
        if($item->sedes_count > 0)
            return response()->json(['message'=>'El proveedor tiene unidades registradas.'], 500); 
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

    public function buscar(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'term' => 'required'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
        $term = $request->input('term');

        $result = Proveedor::where('estado', 1)
                ->where(function ($query) use ($term) {
                    $query->where('nro_documento','like', '%'.$term.'%')                        
                        ->orWhere('razon_social','like', '%'.$term.'%');
                })->limit(10)->get();     
                                 
        return response()->json($result, 200);
    }

    public function buscar_hospedaje(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'term' => 'required'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
        $term = $request->input('term');

        $result = Proveedor::where('estado', 1)->where('servicio_tipo_id', 1)//1:hospedaje
                ->where(function ($query) use ($term) {
                    $query->where('nro_documento','like', '%'.$term.'%')                        
                        ->orWhere('razon_social','like', '%'.$term.'%');
                })->limit(10)->get();     
                                 
        return response()->json($result, 200);
    }

}
