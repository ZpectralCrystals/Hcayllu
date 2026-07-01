<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categoria;
use Auth;
use Validator;
use DataTables;

class CategoriaController extends Controller
{
     //
     public function __construct()
     {
         $this->middleware('auth');
     }  
     
     public function listar(Request $request)
     {
         $query = Categoria::query();
         return DataTables::of($query)->toJson();
     } 
     public function nuevo(Request $request)
     {
        $user = Auth::user();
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
             $item = new Categoria([
                 'nombre' => $request->nombre,
                 'abreviatura' => $request->abreviatura,
                 'descripcion' => $request->descripcion,
                 'estado' => $request->estado,
                 'user_id' => $user->id,
             ]);
 
             // Guardar en la base de datos
             $item->save();
 
             return response()->json(['message' => 'Registrado correctamente'], 201);
     }      
     public function modificar(Request $request, $id)
     {
        $user = Auth::user();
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
             $item = Categoria::find($id);
 
             if (!$item) {
                 return response()->json(['message' => 'Categoria no encontrada'], 404);
             }
 
             // Actualizar los campos
             $item->nombre = $request->nombre;
             $item->abreviatura = $request->abreviatura;
             $item->descripcion = $request->descripcion;
             $item->estado = $request->estado;
             $item->user_id = $user->id;
 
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
 
         $item = Categoria::find($id);             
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
 