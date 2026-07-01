<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sede;
use Auth;
use Validator;
use DataTables;
class ProveedorSedeController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }  
    
    public function listar(Request $request,$id)
    {
        $query = Sede::with('departamento','provincia','distrito')->where('proveedor_id',$id);
        return DataTables::of($query)->toJson();
    } 
    public function nuevo(Request $request)
    {
        // Validación de entrada
        $validator = Validator::make($request->all(), [            
            'nombre' => 'required|string|max:255',          
            'abreviatura' => 'required|string|max:10', 
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // Código HTTP 422 para errores de validación
        }

            // Usuario autenticado
            $user = Auth::user();

            // Creación del nuevo registro
            $item = new Sede([
                'asoc_tipo' => 1,
                'proveedor_id' => $request->elProveedor,
                'nombre' => $request->nombre,
                'abreviatura' => $request->abreviatura,
                'descripcion' => $request->descripcion,
                'departamento_id' =>  ($request->departamento_id != 0 ? $request->departamento_id : null),
                'provincia_id' =>  ($request->provincia_id != 0 ? $request->provincia_id : null),
                'distrito_id' =>  ($request->distrito_id != 0 ? $request->distrito_id : null),
                'direccion' => $request->direccion,
                'dir_referencia' => $request->direccion_ref,
                'user_id' => $user->id,
                'estado' =>  $request->estado,
            ]);

            // Guardar en la base de datos
            $item->save();

            return response()->json(['message' => 'Registrado correctamente'], 201);
    }      
    public function modificar(Request $request, $id)
    {
        // Validación de entrada
        $validator = Validator::make($request->all(), [            
            'nombre' => 'required|string|max:255',          
            'abreviatura' => 'required|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Buscar el registro
            $item = Sede::find($id);

            if (!$item) {
                return response()->json(['message' => 'Sede no encontrada'], 404);
            }

            // Actualizar los campos
            $item->nombre = $request->nombre;
            $item->abreviatura = $request->abreviatura;
            $item->descripcion = $request->descripcion;
            $item->departamento_id = $request->departamento_id != 0 ? $request->departamento_id : null;
            $item->provincia_id = $request->provincia_id != 0 ? $request->provincia_id : null;
            $item->distrito_id = $request->distrito_id != 0 ? $request->distrito_id : null;
            $item->direccion = $request->direccion;
            $item->dir_referencia = $request->direccion_ref;
            $item->user_id = Auth::id(); // ID del usuario autenticado
            $item->estado = $request->estado;

            // Guardar cambios
            $item->save();

            return response()->json(['message' => 'Sede actualizada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al actualizar la sede', 'error' => $e->getMessage()], 500);
        }
    }
    public function eliminar(Request $request, $id)
    {
        $user = Auth::user();

        $item = Sede::withCount(['empleados'])->find($id);             
        if($item == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);
        if($item->empleados_count > 0)
            return response()->json(['message'=>'La sede tiene empleados registrados.'], 500);       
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
