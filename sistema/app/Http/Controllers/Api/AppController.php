<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Hash;
use Session;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Privilegio;
use App\Models\Empleado;
use App\Models\Empleado_programacion;
use App\Models\Programacion_empleado_turno;
use App\Models\Baneo;
use App\Models\Marcacion;
use App\Models\Turno;
use App\Models\Horario;
use stdClass;
use SQLite3;

class AppController extends Controller
{
    /**
     * Logger instance dedicado para AppController
     *
     * @var \Illuminate\Log\Logger
     */
    protected $logger;

    /**
     * Constructor: inicializa el logger en el canal dedicado 'appcontroller'.
     */
    public function __construct()
    {
        $this->logger = Log::channel('appcontroller');
    }

    /**
     * AUTENTICACION
     */

    //Ingresar
    public function login(Request $request)
    {
        $contexto = [
            'endpoint' => 'login',
            'email' => $request->input('email'),
            'device_name' => $request->input('device_name'),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ];

        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
                'device_name' => 'required'
            ]);

            if($validator->fails()) {
                $this->logger->warning('Validación fallida en login', $contexto + [
                    'errors' => $validator->errors()->toArray()
                ]);
                return response()->json(['message'=>'Los parámetros ingresados no son válidos.'], 500);
            }
            //exite correo
            $user = User::with([
                'empleado' => [
                    'identidad_documento',
                    'proveedor.servicio_tipo',
                    'sede'
                ],
                'rol'
            ])->where(function($query) {
                $query->where('asoc_tipo', 0)->orWhere('asoc_tipo', 1);//0:empresa, 1:proveedor, 2:visitante
            })->where('email', $request->email)->first();

            if($user == null) {
                $this->logger->warning('Usuario no encontrado en login', $contexto);
                return response()->json(['message'=>'Estas credenciales no coinciden con nuestros registros.'], 500);
            }
            //habilitado
            if($user->estado == 0) {
                $this->logger->warning('Cuenta deshabilitada en login', $contexto + [
                    'user_id' => $user->id,
                    'asoc_tipo' => $user->asoc_tipo
                ]);
                return response()->json(['message'=>'Su cuenta de usuario se encuentra deshabilitada.'], 500);
            }
            
            //validar
            $credentials = $request->only('email', 'password');
            if (Auth::attempt($credentials, ($request->input('remember') == 'on') ? true : false)) {
                //Eliminamos los otros tokens
                //$user->tokens()->delete(); 
                //creamos uno nuevo
                $token = $user->createToken($request->device_name)->plainTextToken;            

                $resultado = new stdClass();
                $resultado->id = $user->id;
                $resultado->userTipoId = $user->asoc_tipo;
                $resultado->nombre = $user->nombre;
                $resultado->identidadTipo = $user->empleado->identidad_documento->abreviatura;
                $resultado->numeroDocumento = $user->empleado->nro_documento;
                $resultado->apodo = $user->siglas;
                
                if($user->asoc_tipo == 1) {//proveedor
                    $resultado->orgId = $user->empleado->proveedor->id;
                    $resultado->orgNombre = $user->empleado->proveedor->razon_social;
                    $resultado->orgServicioId = $user->empleado->proveedor->servicio_tipo_id;
                    $resultado->orgServicioNombre = $user->empleado->proveedor->servicio_tipo->nombre;    
                    $resultado->rolApp = "";
                } else {//empresa
                    $rolapp = $user->rol->rolapp();
                    //
                    $resultado->rolApp = $user->rol != null ? $rolapp : "";
                    $resultado->orgId = 0;
                    $resultado->orgNombre = config('app.organization');
                    if($rolapp == "ASISTENCIA") {
                        $resultado->orgServicioId = 0;
                        $resultado->orgServicioNombre = $rolapp;
                    } elseif ($rolapp == "ALIMENTACION") {
                        $resultado->orgServicioId = 2;
                        $resultado->orgServicioNombre = "ALIMENTACIÓN";    
                    } else {
                        $resultado->orgServicioId = 99;
                        $resultado->orgServicioNombre = "NO ASIGNADO";    
                    }
                }

                $resultado->sedeId = $user->empleado->sede_id;
                $resultado->sedeNombre = $user->empleado->sede->nombre;
                $resultado->email = $user->email;
                $resultado->token = $token;    
                $resultado->tokenType = "Bearer";   
                $resultado->appVersion = config('app.mobile_version');

                return response()->json($resultado, 200);
            }

            $this->logger->warning('Credenciales inválidas en login', $contexto + [
                'user_id' => $user->id
            ]);
            return response()->json(['message'=>'Estas credenciales no coinciden con nuestros registros.'], 500);
        }
        catch (\Exception $e) {
            $this->logger->error('Excepción no controlada en login', $contexto + [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message'=>'Ocurrió un error al procesar la solicitud.'], 500);
        }
    }

    //Cerrar sesion
    public function logout(Request $request)
    {
        $contexto = [
            'endpoint' => 'logout',
            'user_id' => $request->user() ? $request->user()->id : null,
            'ip' => $request->ip()
        ];

        try {
            $request->user()->tokens()->delete();
            return response()->json(['message' => 'Cierre correcto.'], 200);
        }
        catch (\Exception $e) {
            $this->logger->error('Error en logout', $contexto + [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json(['message' => 'Error al cerrar sesión.'], 500);
        }
    }

    /**
     * SINCRONIZAR
     */

    //Subir data
    public function upload(Request $request)
    {      
        $user = $request->user(); 

        $contexto = [
            'endpoint' => 'upload',
            'user_id' => $user ? $user->id : null,
            'ip' => $request->ip()
        ];

        //verificamos que existan datos para subir
        if($request->has('marcaciones')) {                                  
            if(count($request->marcaciones) == 0){               
                return response()->json(['message' => 'Sin marcaciones'], 200);
            }
        } else { 
            return response()->json(['message' => 'Sin marcaciones'], 200);
        }  

        try 
        {
            $user = $request->user(); 
            $empleado_registrador = $user->empleado;
            $marcaciones = $request->marcaciones;          

            //el empleado esta permitido subir este tipo de datos
            $marcacion_servicio_tipo = $marcaciones[0]["servicio_tipo_id"];//0:ASISTENCIA, 1:HOSPEDAJE, 2:ALIMENTACIÓN, 3:TRANSPORTE, 4:LAVANDERÍA
            if($user->asoc_tipo == 1) {//proveedor
                $empleado_servicio_tipo = $empleado_registrador->proveedor->servicio_tipo_id;
            } else {//empresa
                $rolapp = $user->rol->rolapp();
                if($rolapp == "ASISTENCIA") {
                    $empleado_servicio_tipo = 0;//ASISTENCIA
                } elseif($rolapp == "ALIMENTACION") {
                    $empleado_servicio_tipo = 2;//ALIMENTACIÓN
                } else {
                    $empleado_servicio_tipo = 99;
                }
            }

            if($marcacion_servicio_tipo != $empleado_servicio_tipo) {
                $this->logger->warning('Usuario sin permiso para subir marcaciones', $contexto + [
                    'marcacion_servicio_tipo' => $marcacion_servicio_tipo,
                    'empleado_servicio_tipo' => $empleado_servicio_tipo,
                    'asoc_tipo' => $user->asoc_tipo
                ]);
                return response()->json(['message'=>'El usuario no puede registro este tipo de marcaciones.'], 500);
            }

            if(count($marcaciones) > 0) {           

                DB::beginTransaction();

                foreach ($marcaciones as $marcacion) { 
                    $nuevo = new Marcacion;
                    $nuevo->empleado_id = $marcacion["empleado_id"];//empleado registrado
                    $nuevo->empleado_programacion_id = $marcacion["empleado_programacion_id"] != 0 ? $marcacion["empleado_programacion_id"] : null; 
                    $nuevo->asoc_tipo = $marcacion["asoc_tipo"];  
                    $nuevo->servicio_tipo_id = $marcacion["servicio_tipo_id"] != 0 ? $marcacion["servicio_tipo_id"] : null; 
                    $nuevo->proveedor_id = $marcacion["proveedor_id"] != 0 ? $marcacion["proveedor_id"] : null;
                    $nuevo->sede_id = $empleado_registrador->sede_id;
                    $nuevo->fecha = $marcacion["fecha"];
                    $nuevo->valor_referencial = $marcacion["valor_referencial"] != 0.0 ? $marcacion["valor_referencial"] : null;
                    $nuevo->horario_id = $marcacion["horario_id"] != 0 ? $marcacion["horario_id"] : null; 
                    $nuevo->observaciones = $marcacion["observaciones"];
                    $nuevo->imagen_referencial = $marcacion["imagen_referencial"];
                    $nuevo->user_id = $user->id;
                    $nuevo->estado = 1;
                    $nuevo->save();
                }           

                DB::commit();
            }

            return response()->json(['message' => 'Actualizado correctamente'], 200);           

        }
        catch (\Exception $e) { 
            DB::rollBack();               
            $this->logger->error('Error en upload de marcaciones', $contexto + [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    //subir data + imagenes
    public function upload_images(Request $request)
    {              
        $contexto = [
            'endpoint' => 'upload_images',
            'user_id' => $request->user() ? $request->user()->id : null,
            'ip' => $request->ip()
        ];

        //verificamos que existan datos para subir
        if(!$request->has('marcaciones')) {              
            return response()->json(['message' => 'Sin marcaciones'], 200);
        }  

        try 
        {         
            
            $marcaciones = json_decode($request->input('marcaciones'), true) ?? [];           

            if(count($marcaciones) == 0) {
                return response()->json(['message' => 'Sin marcaciones'], 200);
            }
            
            $user = $request->user(); 
            $empleado_registrador = $user->empleado;
           
            //el empleado esta permitido subir este tipo de datos
            $marcacion_servicio_tipo = $marcaciones[0]["servicio_tipo_id"];//0:ASISTENCIA, 1:HOSPEDAJE, 2:ALIMENTACIÓN, 3:TRANSPORTE, 4:LAVANDERÍA
            if($user->asoc_tipo == 1) {//proveedor
                $empleado_servicio_tipo = $empleado_registrador->proveedor->servicio_tipo_id;
            } else {//empresa
                $rolapp = $user->rol->rolapp();
                if($rolapp == "ASISTENCIA") {
                    $empleado_servicio_tipo = 0;//ASISTENCIA
                } elseif($rolapp == "ALIMENTACION") {
                    $empleado_servicio_tipo = 2;//ALIMENTACIÓN
                } else {
                    $empleado_servicio_tipo = 99;
                }
            }

            if($marcacion_servicio_tipo != $empleado_servicio_tipo) {
                $this->logger->warning('Usuario sin permiso para subir marcaciones con imágenes', $contexto + [
                    'marcacion_servicio_tipo' => $marcacion_servicio_tipo,
                    'empleado_servicio_tipo' => $empleado_servicio_tipo,
                    'asoc_tipo' => $user->asoc_tipo
                ]);
                return response()->json(['message'=>'El usuario no puede registro este tipo de marcaciones.'], 500);
            }

            if(count($marcaciones) > 0) {           

                DB::beginTransaction();

                $marcaciones_guardadas = [];

                foreach ($marcaciones as $marcacion) { 
                    $nuevo = new Marcacion;
                    $nuevo->empleado_id = $marcacion["empleado_id"];//empleado registrado
                    $nuevo->empleado_programacion_id = $marcacion["empleado_programacion_id"] != 0 ? $marcacion["empleado_programacion_id"] : null; 
                    $nuevo->asoc_tipo = $marcacion["asoc_tipo"];  
                    $nuevo->servicio_tipo_id = $marcacion["servicio_tipo_id"] != 0 ? $marcacion["servicio_tipo_id"] : null; 
                    $nuevo->proveedor_id = $marcacion["proveedor_id"] != 0 ? $marcacion["proveedor_id"] : null;
                    $nuevo->sede_id = $empleado_registrador->sede_id;
                    $nuevo->fecha = $marcacion["fecha"];
                    $nuevo->valor_referencial = $marcacion["valor_referencial"];
                    $nuevo->observaciones = $marcacion["observaciones"];
                    $nuevo->imagen_referencial = $marcacion["imagen_referencial"];                    
                    $nuevo->horario_id = $marcacion["horario_id"] != 0 ? $marcacion["horario_id"] : null; 
                    $nuevo->user_id = $user->id;
                    $nuevo->estado = 1;
                    $nuevo->save();

                    // Guardar la marcación en un array para su referencia posterior
                    if($marcacion["imagen_referencial"] != null && $marcacion["imagen_referencial"] != "") {
                        $nombre_imagen = basename($marcacion["imagen_referencial"]); 
                        $marcaciones_guardadas[$nombre_imagen] = $nuevo->id;
                    }                    
                }
             
                //se va cargar imagen   
                if ($request->hasFile('imagenes')) {
                   
                    $files = is_array($request->file('imagenes')) ? $request->file('imagenes') : [$request->file('imagenes')];                    

                    foreach($files as $imagen)
                    {                       
                        // Obtener el nombre original del archivo para encontrar la marcación correspondiente
                        $nombre_original = $imagen->getClientOriginalName();                       

                        try {
                            // Subir la imagen al almacenamiento local
                            $ruta = Storage::disk("local")->putFile('imagenes', $imagen);

                            // Buscar la marcación correspondiente
                            if (isset($marcaciones_guardadas[$nombre_original])) {
                                $marcacionId = $marcaciones_guardadas[$nombre_original];

                                // Actualizar la ruta de la imagen en la base de datos
                                Marcacion::where('id', $marcacionId)->update(['imagen_referencial' => $ruta]);
                            } else {
                                $this->logger->warning('Imagen sin marcación asociada', $contexto + [
                                    'imagen' => $nombre_original
                                ]);
                            }
                        }
                        catch (\Exception $imgEx) {
                            $this->logger->error('Error al guardar imagen', $contexto + [
                                'imagen' => $nombre_original,
                                'exception' => get_class($imgEx),
                                'message' => $imgEx->getMessage()
                            ]);
                            throw $imgEx; // re-lanzar para activar el rollback
                        }
                    }    
                }        

                DB::commit();
            }

            return response()->json(['message' => 'Actualizado correctamente'], 200);           

        }
        catch (\Exception $e) {     
            DB::rollBack(); 
            $this->logger->error('Error en upload_images', $contexto + [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    //Descargar data
    public function download(Request $request)
    {
        //obtenemos el usuario
        $user = $request->user();
        $empleado_registrador = $user->empleado;      

        $contexto = [
            'endpoint' => 'download',
            'user_id' => $user ? $user->id : null,
            'asoc_tipo' => $user ? $user->asoc_tipo : null,
            'sede_id' => $empleado_registrador ? $empleado_registrador->sede_id : null,
            'ip' => $request->ip()
        ];
        
        //obtenemos el tipo de datos a descargar
        if($user->asoc_tipo == 1) {//proveedor
            $empleado_servicio_tipo = $empleado_registrador->proveedor->servicio_tipo_id;//1:HOSPEDAJE, 2:ALIMENTACIÓN, 3:TRANSPORTE, 4:LAVANDERÍA
        } else {//empresa
            $rolapp = $user->rol->rolapp();
            if($rolapp == "ASISTENCIA") {
                $empleado_servicio_tipo = 0;//ASISTENCIA
            } elseif($rolapp == "ALIMENTACION") {
                $empleado_servicio_tipo = 2;//ALIMENTACIÓN
            } else {
                $empleado_servicio_tipo = 99;
            }
        }

        if($empleado_servicio_tipo == 99) {            
            $this->logger->warning('Usuario sin servicio asignado en download', $contexto);
            return response()->json(['message'=>'No tienes asignado un servicio.'], 500);
        }

        try 
        {
            //periodo a extraer datos             
            $ahora = Carbon::now();
            $periodo_inicio = $ahora->copy()->subMonths(1)->startOfDay();
            $periodo_fin = $ahora->copy()->addMonths(1)->startOfDay();
            
            //creamos la base de datos sqlite
            $database_name = str_pad((string)$user->id, 6, "0", STR_PAD_LEFT).uniqid();            
            $ruta = Storage::disk("local")->path("databases/".$database_name.".sqlite");

            $db = new SQLite3($ruta);   
            
            /**
             * VERSION
             */

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS version (id INTEGER PRIMARY KEY, app TEXT, servicio TINYINT, version TEXT)');
    
            //insertamos los datos
            $script = 'INSERT INTO version (id, app, servicio, version) ';
            $script .= 'VALUES (1, "'.config('app.mobile_version').'", '.$empleado_servicio_tipo.', "'.$ahora->format('Y-m-d').'")';
            $db->exec($script);

            /**
             * EMPLEADOS
             */

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS empleados (id INTEGER PRIMARY KEY, codigo TEXT, asoc_tipo TINYINT, nro_documento TEXT, nombre TEXT, apaterno TEXT, amaterno TEXT, identidad_documento TEXT, area TEXT, categoria TEXT, cargo TEXT, turno_id INT, turno TEXT, guardia TEXT, hospedaje_id INT, hospedaje_text TEXT)');
    
            //obtenemos los datos (empleado de empresa y visitantes) que esten activos   
            $empleados = Empleado::With(['identidad_documento','area','categoria','turno','guardiania', 'hospedajes.proveedor'])
                        ->where(function($query) {
                            $query->where('asoc_tipo', 0)->orWhere('asoc_tipo', 2);//0:empresa, 1:proveedor, 2:visitante
                        })->where('estado', 1)->get();            

            //insertamos
            foreach ($empleados as $empleado) {
                $script = 'INSERT INTO empleados (id, codigo, asoc_tipo, nro_documento, nombre, apaterno, amaterno, identidad_documento, area, categoria, cargo, turno_id, turno, guardia, hospedaje_id, hospedaje_text) ';
                $script .= 'VALUES ('.$empleado->id.', "'.$empleado->codigo.'", '.$empleado->asoc_tipo.', "'.$this->safeText($empleado->nro_documento).'", "'.$empleado->nombre.'", "'.$this->safeText($empleado->apaterno).'", "'.$this->safeText($empleado->amaterno).'", "'.$this->safeText($empleado->identidad_documento->abreviatura ?? null).'", "'.$this->safeText($empleado->area->nombre ?? null).'", "'.$this->safeText($empleado->categoria->nombre ?? null).'", "'.$this->safeText($empleado->cargo).'", '.$this->safeNumber($empleado->turno_id).', "'.$this->safeText($empleado->turno->abreviatura ?? null).'", "'.$this->safeText($empleado->guardiania->nombre ?? null).'", '.$this->hospedajes($empleado->hospedajes)[0].', "'.$this->hospedajes($empleado->hospedajes)[1].'")';
                $db->exec($script);
            }

            //error_log('EMPLEADOS: '.count($empleados));

            /**
             * PROGRAMACIONES
             */        

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS programaciones (id INTEGER PRIMARY KEY, empleado_id INT, asoc_tipo TINYINT, fecha_inicio TEXT, fecha_fin TEXT, servicios TEXT)');

            //obtenemos los datos (programaciones de los empleados de la empresa donde debe asistir dentro del periodo de usabilidad)
            $empleado_programaciones = Empleado_programacion::where(function($query) {
                                            $query->where('asoc_tipo', 0)->orWhere('asoc_tipo', 2);//0:empresa, 1:proveedor, 2:visitante
                                        })->where('asiste', 1)->where('fecha_fin', '>=', $periodo_inicio)->get();

            //insertamos
            foreach ($empleado_programaciones as $empleado_programacion) {
                $script = 'INSERT INTO programaciones (id, empleado_id, asoc_tipo, fecha_inicio, fecha_fin, servicios) ';
                $script .= 'VALUES ('.$empleado_programacion->id.', '.$empleado_programacion->empleado_id.', '.$empleado_programacion->asoc_tipo.', "'.$empleado_programacion->fecha_inicio->format('Y-m-d H:i:s').'", "'.$empleado_programacion->fecha_fin->format('Y-m-d H:i:s').'", "'.$empleado_programacion->servicios.'")';
                $db->exec($script);
            }

            //error_log('PROGRAMACIONES: '.count($empleado_programaciones));

            /**
             * TURNOS DE PROGRAMACIONES
             */

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS programacion_turnos (id INTEGER PRIMARY KEY, empleado_programacion_id INT, turno_id INT, fecha_inicio TEXT, fecha_fin TEXT)');

            //obtenemos los datos (programaciones de los empleados de la empresa donde debe asistir dentro del periodo de usabilidad)
            $programacion_empleado_turnos = Programacion_empleado_turno::where('fecha_fin', '>=', $periodo_inicio)->where('fecha_inicio', '<=', $periodo_fin)->get();

            //insertamos
            foreach ($programacion_empleado_turnos as $programacion_empleado_turno) {
                $script = 'INSERT INTO programacion_turnos (id, empleado_programacion_id, turno_id, fecha_inicio, fecha_fin) ';
                $script .= 'VALUES ('.$programacion_empleado_turno->id.', '.$programacion_empleado_turno->empleado_programacion_id.', '.$programacion_empleado_turno->turno_id.', "'.$programacion_empleado_turno->fecha_inicio->format('Y-m-d H:i:s').'", "'.$programacion_empleado_turno->fecha_fin->format('Y-m-d H:i:s').'")';
                $db->exec($script);
            }

            //error_log('TURNOS: '.count($programacion_empleado_turnos));

            /**
             * BANEOS
             */

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS baneos (id INTEGER PRIMARY KEY, empleado_id INT, servicio_tipo_id INT, fecha_inicio TEXT, fecha_fin TEXT, observaciones TEXT)');
            
            //obtenemos los baneos a empleados en el tipo de servicios (solo hospedaje, transporte, alimentacion, lavanderia) dentro del periodo de usabilidad
            $baneos = Baneo::where('servicio_tipo_id', $empleado_servicio_tipo)->where('fecha_fin', '>=', $periodo_inicio)->where('fecha_inicio', '<=', $periodo_fin)->get();

            //insertamos
            foreach ($baneos as $baneo) {
                $script = 'INSERT INTO baneos (id, empleado_id, servicio_tipo_id, fecha_inicio, fecha_fin, observaciones) ';
                $script .= 'VALUES ('.$baneo->id.', '.$baneo->empleado_id.', '.$baneo->servicio_tipo_id.', "'.$baneo->fecha_inicio->format('Y-m-d H:i:s').'", "'.$baneo->fecha_fin->format('Y-m-d H:i:s').'", "'.$baneo->observaciones.'")';
                $db->exec($script);
            }

            //error_log('BANEOS: '.count($baneos));

            /**
             * MARCACIONES
             */

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS marcaciones (id INTEGER PRIMARY KEY, empleado_id INT, empleado_nombre TEXT, empleado_programacion_id INT, asoc_tipo TINYINT, servicio_tipo_id INT, proveedor_id INT, sede_id INT, fecha TEXT, valor_referencial DECIMAL(10,5), horario_id INT, observaciones TEXT, imagen_referencial TEXT, user_id INT, user_siglas TEXT, estado TINYINT, sync TINYINT)');
            
            $query = Marcacion::with(['empleado','user'])->where(function($query) {
                $query->where('asoc_tipo', 0)->orWhere('asoc_tipo', 2);//0:empresa, 1:proveedor, 2:visitante
            })->where('fecha', '>=', $periodo_inicio)->where('user_id', $user->id);

            //filtrar por tipo de servicio
            if($empleado_servicio_tipo == 0) {//ASISTENCIA (servicio_tipo_id == null y solo de la sede del empleado)
                //error_log('ASISTENCIA');
                $query->whereNull('servicio_tipo_id')->where('sede_id', $empleado_registrador->sede_id); 
            } else { //OTROS SERVICIOS (tipo de servicio y solo del proveedor)
                if($user->asoc_tipo == 1) {//proveedor 
                    $query->where('servicio_tipo_id', $empleado_servicio_tipo)->where('proveedor_id', $empleado_registrador->proveedor_id);
                } else {//empleado de la empresa (ALIMENTACION)
                    $query->where('servicio_tipo_id', $empleado_servicio_tipo);
                }                
            }     
            
            $marcaciones = $query->get();
            
            //insertamos
            foreach ($marcaciones as $marcacion) {
                $script = 'INSERT INTO marcaciones (id, empleado_id, empleado_nombre, empleado_programacion_id, asoc_tipo, servicio_tipo_id, proveedor_id, sede_id, fecha, valor_referencial, horario_id, observaciones, imagen_referencial, user_id, user_siglas, estado, sync) ';
                $script .= 'VALUES ('.$marcacion->id.', '.$marcacion->empleado_id.',  "'.$marcacion->empleado->nombre." ".$this->safeText($marcacion->empleado->apaterno)." ".$this->safeText($marcacion->empleado->amaterno).'", '.$this->safeNumber($marcacion->empleado_programacion_id).', '.$marcacion->asoc_tipo.', '.$this->safeNumber($marcacion->servicio_tipo_id).', '.$this->safeNumber($marcacion->proveedor_id).', '.$marcacion->sede_id.', "'.$marcacion->fecha->format('Y-m-d H:i:s').'", '.$this->safeNumber($marcacion->valor_referencial).', '.$this->safeNumber($marcacion->horario_id).', "'.$marcacion->observaciones.'", "'.$marcacion->imagen_referencial.'", '.$marcacion->user_id.', "'.$marcacion->user->siglas.'", '.$marcacion->estado.', 1)';
                $db->exec($script);
            }

            
            //error_log('MARCACIONES: '.count($marcaciones));

            /**
             * HORARIOS 
             */

            //creamos la tabla
            $db->exec('CREATE TABLE IF NOT EXISTS horarios (id INTEGER PRIMARY KEY, turno_id INT, servicio_tipo_id INT, nombre TEXT, abreviatura TEXT, hora_inicio TEXT, hora_fin TEXT)');
             
            $horarios = Horario::where('estado', 1)->get();

            //insertamos
            foreach ($horarios as $horario) {
                $script = 'INSERT INTO horarios (id, turno_id, servicio_tipo_id, nombre, abreviatura, hora_inicio, hora_fin) ';
                $script .= 'VALUES ('.$horario->id.', '.$this->safeNumber($horario->turno_id).', '.$this->safeNumber($horario->servicio_tipo_id).', "'.$horario->nombre.'", "'.$horario->abreviatura.'", "'.$this->safeText($horario->hora_inicio).'", "'.$this->safeText($horario->hora_fin).'")';
                $db->exec($script);
            }     
            
            //error_log('HORARIOS: '.count($horarios));

            //------------------------

            $db->close();

            //descargamos       
            $headers = array();
            return response()->download($ruta, "hcaylludb.sqlite", $headers)->deleteFileAfterSend(true);
        }
        catch (\Exception $e) { 
            $this->logger->error('Error en download', $contexto + [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    protected function safeText($texto)
    {
        if($texto != null) {
            return $texto;
        } else {
            return "";
        }
    }

    protected function safeNumber($numero)
    {
        if($numero != null) {
            return $numero;
        } else {
            return "0";
        }
    }

    protected function hospedajes($hospedajes)
    {
        if($hospedajes != null) {
            if(count($hospedajes) > 0) {
                return [$hospedajes[0]->proveedor_id, $hospedajes[0]->proveedor->razon_social];
            } else {
                return ["0",""];
            }
        } else {
            return ["0",""];
        }
    }
}
