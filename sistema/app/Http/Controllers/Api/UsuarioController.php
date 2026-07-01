<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Empleado;
use DataTables;
use Validator;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function listar(Request $request)
    {             
        $query = User::with(['rol','empleado'=>['area','proveedor']]);

        if($request->has('tipo_usuario')) {
            if($request->tipo_usuario != -1) 
                $query->where('asoc_tipo', $request->tipo_usuario);
        }

        return DataTables::of($query)->toJson();
    }

    /**
     * RESGISTRA USUARIO  //0:empresa, 1:proveedor, 2:visitante
     */
    public function empresa_nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [            
            'rol_id' => 'required',             
            'empleado_id' => 'required',               
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed']             
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }
        
        try 
        {
            $empleado = Empleado::where('asoc_tipo', 0)->find($request->empleado_id);

            if($empleado == null)
                return response()->json(['message'=>'No se pudo encontrar el empleado'], 500);

            $new_user = new User;            
            $new_user->asoc_tipo = 0;//0:empresa, 1:proveedor, 2:visitante
            $new_user->rol_id = $request->rol_id;
            $new_user->empleado_id = $request->empleado_id;            
            $new_user->siglas = mb_strtoupper(substr(trim($empleado->nombre),0,1),'UTF-8').mb_strtoupper(substr(trim($empleado->apaterno),0,1),'UTF-8');
            $new_user->apodo = mb_strtoupper(substr(trim($empleado->nombre),0,1),'UTF-8').". ".$empleado->apaterno;
            $new_user->nombre = $empleado->nombre." ".$empleado->apaterno." ".$empleado->amaterno;
            $new_user->email = $request->email;
            $new_user->password =  Hash::make($request->password);
            $new_user->estado = 1; 

            if($new_user->save())
                return response()->json(['message'=>'Registrado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo registrar'], 500);            
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function proveedor_nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [                      
            'empleado_id' => 'required',               
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed']
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }
        
        try 
        {
            $empleado = Empleado::where('asoc_tipo', 1)->find($request->empleado_id);

            if($empleado == null)
                return response()->json(['message'=>'No se pudo encontrar el empleado'], 500);

            $new_user = new User;            
            $new_user->asoc_tipo = 1;//0:empresa, 1:proveedor, 2:visitante   
            $new_user->empleado_id = $request->empleado_id;
            $new_user->siglas = mb_strtoupper(substr(trim($empleado->nombre),0,1),'UTF-8').mb_strtoupper(substr(trim($empleado->apaterno),0,1),'UTF-8');
            $new_user->apodo = mb_strtoupper(substr(trim($empleado->nombre),0,1),'UTF-8').". ".$empleado->apaterno;
            $new_user->nombre = $empleado->nombre." ".$empleado->apaterno." ".$empleado->amaterno;
            $new_user->email = $request->email;
            $new_user->password =  Hash::make($request->password);
            $new_user->estado = 1; 

            if($new_user->save())
                return response()->json(['message'=>'Registrado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo registrar'], 500);            
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    /**
     * ACTUALIZAR ROL Y ESTADO
     */
    public function empresa_modificar(Request $request, $id)
    {       
        $user = Auth::user();

        $validator = Validator::make($request->all(), [             
            'rol_id' => 'required', 
            'estado' => 'required',       
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $edit_user = User::find($id);          

            if($edit_user == null)
                return response()->json(['message'=>'No se pudo encontrar'], 500);
                        
            $edit_user->rol_id = $request->rol_id;
            $edit_user->estado = $request->estado;
            
            if($edit_user->save())
                return response()->json(['message'=>'Actualizado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo actualizar'], 500);            
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function proveedor_modificar(Request $request, $id)
    {       
        $user = Auth::user();

        $validator = Validator::make($request->all(), [            
            'estado' => 'required',       
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $edit_user = User::find($id);          

            if($edit_user == null)
                return response()->json(['message'=>'No se pudo encontrar'], 500);
                                   
            $edit_user->estado = $request->estado;
            
            if($edit_user->save())
                return response()->json(['message'=>'Actualizado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo actualizar'], 500);            
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    /**
     * CAMBIAR CONTRASEÑA
     */
    public function cambiar_password(Request $request, $id)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string', 'min:8', 'confirmed']      
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $pass_user = User::find($id);

            if($pass_user == null)
                return response()->json(['message'=>'No se pudo encontrar'], 500);

            $pass_user->password = Hash::make($request->password);           
            
            if($pass_user->save())
                return response()->json(['message'=>'Actualizado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo actualizar'], 500);

        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    } 
}
