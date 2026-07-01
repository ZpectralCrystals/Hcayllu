<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Sede;
use App\Models\Servicio_tipo;
use App\Models\Empleado;
use App\Models\Asistencia;
use App\Models\Proveedor;
use App\Models\Guardiania_estado;
use App\Models\Marcacion;
use App\Models\Empleado_programacion;
use App\Models\Horario;
use App\Exports\GenericoExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {        
        $proyectos = Proyecto::where('estado', 1)->get();    
        $sedes = Sede::where('asoc_tipo', 0)->where('estado', 1)->get();;//0:empresa, 1:proveedor     
        $servicio_tipos = Servicio_tipo::where('estado', 1)->get();
        $proveedores = Proveedor::where('estado', 1)->get();
        return view('admin.reportes.index', compact('proyectos','sedes','servicio_tipos','proveedores'));
    }

    /**
     * ASISTENCIA FINALIZADO
     */
    public function reporte_asistencia(Request $request)
    {
        $proyecto_id = $request->has('proyecto_id') ?  $request->proyecto_id : 0;
        $sede_id = $request->has('sede_id') ?  $request->sede_id : 0;
        $empleado_id = $request->has('empleado_id') ?  $request->empleado_id : 0;

        $query = Empleado::with([
                'identidad_documento:id,abreviatura',
                'categoria:id,abreviatura',
                'proyecto:id,abreviatura',
                'sede:id,abreviatura',
                'area:id,abreviatura',
                'guardiania:id,abreviatura',
                'turno:id,abreviatura'
            ])
            ->where('asoc_tipo', 0)
            ->where('estado', 1)
            ->select('id', 'nro_documento', 'nombre', 'apaterno', 'amaterno', 'proyecto_id', 'sede_id', 'area_id', 'categoria_id', 'turno_id', 'guardiania_id', 'identidad_documento_id');

        if($proyecto_id != 0) {
            $query->where('proyecto_id', $proyecto_id);
        }

        if($sede_id != 0) {
            $query->where('sede_id', $sede_id);
        }

        if($empleado_id != 0) {
            $query->where('id', $empleado_id);
        }
     
        //
        $empleados = $query->get();

        $guardia_estados = Guardiania_estado::where('estado', 1)->get();
      
        $fecha_inicio = Carbon::parse($request->fecha_inicio)->startOfDay();
        $fecha_final = Carbon::parse($request->fecha_final)->startOfDay();


        //
        $asistencias_raw = Asistencia::with('guardiania_estado')->whereBetween('fecha', [$fecha_inicio, $fecha_final])->get();

        $asistencias_indexadas = [];
        foreach ($asistencias_raw as $asistencia) {
            $fecha_key = Carbon::parse($asistencia->fecha)->toDateString();
            $asistencias_indexadas[$asistencia->empleado_id][$fecha_key] = $asistencia;
        }

        //cargamos las cabeceras
        $data_header_1 = [ "EMPLEADO", "", "", "", "", "", "", "", "", "", "", ""];
        $data_header_2 = [ "N°", "TIPO DOC.", "NRO. DOC.", "NOMBRE", "A. PATERNO", "A. MATERNO", "PROYECTO", "SEDE", "AREA", "CATEGORIA", "TURNO", "GUARDIA" ];

        //
        $filas = 2;
        $columnas = 12;
        //

        $cont_dias = 0;
        $fecha_loop = $fecha_inicio->copy();
        while ($fecha_loop->lte($fecha_final)) {
            $data_header_1[] = $cont_dias == 0 ? "ASISTENCIA: ".$fecha_inicio->format('d/m/Y')." - ".$fecha_final->format('d/m/Y') : "";
            $data_header_2[] = $fecha_loop->format('d/m');
            $fecha_loop->addDay();
            $cont_dias++;
        }

        $data_header_1 = array_merge($data_header_1, ["RESUMEN","","",""]);
        $data_header_2 = array_merge($data_header_2, ["DIAS TOT.", "DIAS PROG.","DIAS ASIST.","DIAS CONT."]);

        foreach ($guardia_estados as $i => $estado) {
            $data_header_1[] = $i == 0 ? "TIPOS DE ASISTENCIA" : "";
            $data_header_2[] = $estado->abreviatura;
        }

        //
        $columnas += $cont_dias + 4 + count($guardia_estados);

        //agregamos las filas de head
        $resultado = [$data_header_1, $data_header_2];
       
        //
        foreach ($empleados as $index => $empleado) {

            $fecha_actual = $fecha_inicio->copy();

            //contadores
            $dias_prog = $dias_asist = $dias_cont = 0;
            $estados_cont = array_fill_keys($guardia_estados->pluck('id')->toArray(), 0);
           
            //
            $data_empleado = [
                $index + 1,
                $empleado->identidad_documento->abreviatura ?? "-",
                $empleado->nro_documento,
                $empleado->nombre,
                $empleado->apaterno,
                $empleado->amaterno,
                $empleado->proyecto->abreviatura ?? "-",
                $empleado->sede->abreviatura ?? "-",
                $empleado->area->abreviatura ?? "-",
                $empleado->categoria->abreviatura ?? "-",
                $empleado->turno->abreviatura ?? "-",
                $empleado->guardiania->abreviatura ?? "-"
            ];

            //recorremos el rango de fechas
            while ($fecha_actual->lte($fecha_final)) {

                $fecha_key = $fecha_actual->toDateString();
                $asistencia_dia = $asistencias_indexadas[$empleado->id][$fecha_key] ?? null;
               
                if($asistencia_dia != null) {
                    $estado = $asistencia_dia->guardiania_estado;
                    $data_empleado[] = $estado->abreviatura ?? "-";

                    if ($estado->id != 2) $dias_prog++;
                    if ($estado->id == 1) $dias_asist++;
                    if ($estado->cuenta == 1) $dias_cont++;
                    if (isset($estados_cont[$estado->id])) $estados_cont[$estado->id]++;  
                  
                } else {
                    $data_empleado[] = "-";
                }               

                $fecha_actual->addDay();
            }

            //totales
            $data_empleado[] = strval($cont_dias);
            $data_empleado[] = strval($dias_prog);
            $data_empleado[] = strval($dias_asist);
            $data_empleado[] = strval($dias_cont);

            //estados
            foreach ($guardia_estados as $estado) {
                $data_empleado[] = strval($estados_cont[$estado->id]);
            }

            $resultado[] = $data_empleado;
        }

        //
        $ahora = Carbon::now();
        $rango = 'A1:'.$this->indiceAExcel($columnas - 1).(count($resultado)); 
        $estilos = array(
            "borde" => $rango,
            "cabecera" => 'A1:'.$this->indiceAExcel($columnas - 1).'2',            
            "combinar" => array(
                'A1:'.$this->indiceAExcel(11).'1',
                $this->indiceAExcel(12).'1:'.$this->indiceAExcel(11 + $cont_dias).'1',
                $this->indiceAExcel(12 + $cont_dias).'1:'.$this->indiceAExcel(15 + $cont_dias).'1',
                $this->indiceAExcel(16 + $cont_dias).'1:'.$this->indiceAExcel($columnas - 1).'1'
            )        
        );

        return Excel::download(new GenericoExport($resultado,$estilos), 'ASISTENCIA-'.$ahora->format('YmdHi').'.xlsx');
    }
   
    public function reporte_servicio_general(Request $request)
    {  
        $servicio_tipo = Servicio_tipo::findOrFail($request->servicio_tipo_id);     
        $proveedor_id = $request->has('proveedor_id') ? $request->proveedor_id : 0;   
        $proveedor = Proveedor::find($proveedor_id);
        $empleado_id = $request->has('empleado_id') ? $request->empleado_id : 0;
        $query = Empleado::with(['identidad_documento','categoria','proyecto','sede','area','guardiania','turno'])
                    ->whereIn('asoc_tipo', [0, 2])//0:empresa, 1:proveedor, 2:visitante
                    ->where('estado', 1);
      
        if($empleado_id != 0) {
            $query->where('id', $empleado_id);
        }

        $filas = 0;
        $columnas = 0;
            
        $empleados = $query->get();

        $ahora = Carbon::now();
        $resultado = array();
        $header_fecha_actual = Carbon::parse($request->fecha_inicio)->startOfDay();
        $header_fecha_final = Carbon::parse($request->fecha_final)->startOfDay();

        //cargamos las cabeceras
        $data_header_0 = [ $servicio_tipo->nombre.($proveedor ? (": ".$proveedor->razon_social) : ""), "", "", "", "", "", "", "", "", "", "", "" ];
        $data_header_1 = [ "EMPLEADO", "", "", "", "", "", "", "", "", "", "", ""];
        $data_header_2 = [ "N°", "TIPO DOC.", "NRO. DOC.", "NOMBRE", "A. PATERNO", "A. MATERNO", "PROYECTO", "SEDE", "AREA", "CATEGORIA", "TURNO", "GUARDIA" ];

        //
        $filas+=3;
        $columnas+=12;

        $cont_dias = 0;
        //recorremos el rango de fechas
        while ($header_fecha_actual->lessThanOrEqualTo($header_fecha_final)) {
            $data_header_0[] = "";
            $data_header_1[] = $cont_dias == 0 ? ("SERVICIOS: ".$header_fecha_actual->format('d/m/Y')." - ".$header_fecha_final->format('d/m/Y')) : "";
            $data_header_2[] = $header_fecha_actual->format('d/m');            
            $header_fecha_actual = $header_fecha_actual->copy()->addDays(1);
            $cont_dias++;
        }   
        
        $data_header_0 = array_merge($data_header_0, ["","","",""]);
        $data_header_1 = array_merge($data_header_1, ["RESUMEN","","",""]);
        $data_header_2 = array_merge($data_header_2, ["DIAS TOT.","DIAS PROG.","SERV. PROG.","SERV. PREST."]);

        //
        $columnas+=$cont_dias + 4;      
      
        //agregamos las filas de head
        $resultado[] = $data_header_0;
        $resultado[] = $data_header_1;
        $resultado[] = $data_header_2;

        $cont_empleados = 0;
        foreach ($empleados as $empleado) {

            $fecha_actual = Carbon::parse($request->fecha_inicio)->startOfDay();
            $fecha_final = Carbon::parse($request->fecha_final)->startOfDay();
            //
            $programaciones = Empleado_programacion::where('empleado_id', $empleado->id)->where('asiste', 1)      
                            ->where(function($query) use ($fecha_actual, $fecha_final){
                                $query->where(function($query) use ($fecha_actual, $fecha_final){
                                    $query->whereDate('fecha_inicio', '>=', $fecha_actual)->whereDate('fecha_inicio', '<=', $fecha_final);
                                })->orWhere(function ($query) use ($fecha_actual, $fecha_final) {
                                    $query->whereDate('fecha_fin', '>=', $fecha_actual)->whereDate('fecha_fin', '<=', $fecha_final);
                                });
                            })->get();
            //
            //contadores
            $dias_prog = 0;
            $serv_prog = 0;
            $serv_pres = 0;            

            //
            $data_empleado = [
                ($cont_empleados + 1),
                $empleado->identidad_documento->abreviatura ?? "-",
                $empleado->nro_documento ?? "",
                $empleado->nombre,
                $empleado->apaterno ?? "",
                $empleado->amaterno ?? "",
                $empleado->proyecto->abreviatura ?? "-",
                $empleado->sede->abreviatura ?? "-",
                $empleado->area->abreviatura ?? "-",
                $empleado->categoria->abreviatura ?? "-",
                $empleado->turno->abreviatura ?? "-",
                $empleado->guardiania->abreviatura ?? "-"
            ];

            $transporte_count = array();

            //recorremos el rango de fechas
            while ($fecha_actual->lessThanOrEqualTo($fecha_final)) {

                $m_query = Marcacion::where('empleado_id', $empleado->id)->where('servicio_tipo_id', $servicio_tipo->id);
                if($proveedor != null) {
                    $m_query->where('proveedor_id', $proveedor->id);
                }
                $dia_marcaciones = $m_query->whereDate('fecha', $fecha_actual)->count();
                    
                $serv_pres += $dia_marcaciones;   
                //tiene programacion
                if($servicio_tipo->id == 1)//HOSPEDAJE
                {
                    //un dia antes de inicio / un dia antes de fin
                    $dia_programacion = $programaciones->where('fecha_inicio', '<=', $fecha_actual->copy()->addDays(1))->where('fecha_fin', '>=',  $fecha_actual->copy()->addDays(1))->first();
                    
                    if($dia_programacion) {
                        $dias_prog++;
                        $serv_prog+=1;
                        $data_empleado[] = $dia_marcaciones."/1";
                    } else {
                        $data_empleado[] = $dia_marcaciones."/0";
                    }
                    
                }
                elseif($servicio_tipo->id == 2)//ALIMENTACIÓN
                {
                    $dia_programacion = $programaciones->where('fecha_inicio', '<=', $fecha_actual->copy()->addDays(1))->where('fecha_fin', '>=',  $fecha_actual)->first();
                    if($dia_programacion) {
                        //es el dia antes
                        $registros = $dia_programacion->fecha_inicio == $fecha_actual->copy()->addDays(1) ? 1 : 3;                        
                        $dias_prog++;
                        $serv_prog += $registros;
                        $data_empleado[] = $dia_marcaciones."/".$registros;
                    } else {
                        $data_empleado[] = $dia_marcaciones."/0";
                    }
                }
                elseif($servicio_tipo->id == 3)//TRANSPORTE
                {
                    $dia_programacion = $programaciones->where('fecha_inicio', '<=', $fecha_actual->copy()->addDays(1))->where('fecha_fin', '>=',  $fecha_actual)->first();
                    if($dia_programacion) {
                        $dias_prog++;                        
                    }
                    $data_empleado[] = strval($dia_marcaciones);
                }
                elseif($servicio_tipo->id == 4)//LAVANDERÍA
                {
                    $dia_programacion = $programaciones->where('fecha_inicio', '<=', $fecha_actual)->where('fecha_fin', '>=',  $fecha_actual)->first();
                    if($dia_programacion) {
                        $dias_prog++;
                    }
                    $data_empleado[] = strval($dia_marcaciones);
                }
                else {
                    $data_empleado[] = "-";
                }

                $fecha_actual = $fecha_actual->copy()->addDays(1);
            }

            //totales
            $data_empleado[] = strval($cont_dias);
            $data_empleado[] = strval($dias_prog);
            $data_empleado[] = strval($serv_prog);
            $data_empleado[] = strval($serv_pres);

            $resultado[] = $data_empleado;
            $cont_empleados++;
        }

        //
        $filas += $cont_empleados;

        $rango = 'A1:'.$this->indiceAExcel($columnas - 1).$filas;  

        $estilos = array(
            "borde" => $rango,
            "cabecera" => 'A1:'.$this->indiceAExcel($columnas - 1).'3',
            "combinar" => array(
                'A1:'.$this->indiceAExcel($columnas - 1).'1',
                'A2:'.$this->indiceAExcel(11).'2',
                $this->indiceAExcel(12).'2:'.$this->indiceAExcel(12 + $cont_dias - 1).'2',
                $this->indiceAExcel(12 + $cont_dias).'2:'.$this->indiceAExcel($columnas - 1).'2'
            )
        );

        return Excel::download(new GenericoExport($resultado, $estilos), 'SERVICIOS-GENERAL-'.$ahora->format('YmdHi').'.xlsx');
    }

    public function reporte_servicio_alimentacion(Request $request)
    {  
        #turno noche desde config app
        $turno_noche = config('app.turno_noche'); //default 2
        $turno_dia = config('app.turno_dia'); //default 1       
        $horario_cena = config('app.horario_cena'); //default 7
        $horario_desayuno = config('app.horario_desayuno'); //default 5

        //horarios
        $horarios = Horario::where('servicio_tipo_id', 2)->where('estado', 1)->get();//2:ALIMENTACION
        //empleados
        $empleado_id = $request->has('empleado_id') ? $request->empleado_id : 0;
        $query = Empleado::with(['identidad_documento','categoria','proyecto','sede','area','guardiania','turno'])
                    ->whereIn('asoc_tipo', [0, 2])//0:empresa, 1:proveedor, 2:visitante
                    ->where('estado', 1);
      
        if($empleado_id != 0) {
            $query->where('id', $empleado_id);
        }
        $empleados = $query->get();
        
        //rango de fechas           
        $resultado = array();
        $header_fecha_actual = Carbon::parse($request->fecha_inicio)->startOfDay();
        $header_fecha_final = Carbon::parse($request->fecha_final)->startOfDay();

        //cargamos las cabeceras
        $data_header_0 = [ "ALIMENTACIÓN", "", "", "", "", "", "", "", "", "", "", "" ];
        $data_header_1 = [ "EMPLEADO", "", "", "", "", "", "", "", "", "", "", ""];
        $data_header_2 = [ "N°", "TIPO DOC.", "NRO. DOC.", "NOMBRE", "A. PATERNO", "A. MATERNO", "PROYECTO", "SEDE", "AREA", "CATEGORIA", "TURNO", "GUARDIA" ];

        //
        $filas = 3;
        $columnas = 12;

        $cont_fila_dias = 0;
        //recorremos el rango de fechas
        while ($header_fecha_actual->lessThanOrEqualTo($header_fecha_final)) {
            //           
            foreach ($horarios as $horario) {
                //
                $data_header_0[] = $cont_fila_dias == 0 ? ("SERVICIOS: ".$header_fecha_actual->format('d/m/Y')." - ".$header_fecha_final->format('d/m/Y')) : "";
                $data_header_1[] = $header_fecha_actual->format('d/m/Y');     
                $data_header_2[] = $horario->abreviatura;     
                $cont_fila_dias++;
            } 
            //  
            $data_header_0[] = "";
            $data_header_1[] = $header_fecha_actual->format('d/m/Y');   
            $data_header_2[] = "RAN";
            $cont_fila_dias++;
            //
            $header_fecha_actual->addDays(1);
        }   
        //
        $data_header_0 = array_merge($data_header_0, ["","","",""]);
        $data_header_1 = array_merge($data_header_1, ["RESUMEN","","",""]);
        $data_header_2 = array_merge($data_header_2, ["MARCADO (1)","FALTA (X)","ENTREGADO (E)","TOTAL"]);
        
        $columnas += $cont_fila_dias + 4;              
        //agregamos las filas de head
        $resultado[] = $data_header_0;
        $resultado[] = $data_header_1;
        $resultado[] = $data_header_2;

        $cont_empleados = 0;
        foreach ($empleados as $empleado) {

            $fecha_actual = Carbon::parse($request->fecha_inicio)->startOfDay();
            $fecha_final = Carbon::parse($request->fecha_final)->startOfDay();
           
            //contadores
            $marcado = 0;
            $falta = 0;
            $entregado = 0;           

            //
            $data_empleado = [
                ($cont_empleados + 1),
                $empleado->identidad_documento->abreviatura ?? "-",
                $empleado->nro_documento ?? "",
                $empleado->nombre,
                $empleado->apaterno ?? "",
                $empleado->amaterno ?? "",
                $empleado->proyecto->abreviatura ?? "-",
                $empleado->sede->abreviatura ?? "-",
                $empleado->area->abreviatura ?? "-",
                $empleado->categoria->abreviatura ?? "-",
                $empleado->turno->abreviatura ?? "-",
                $empleado->guardiania->abreviatura ?? "-"
            ];

            //recorremos el rango de fechas
            while ($fecha_actual->lessThanOrEqualTo($fecha_final)) {
                //
                $programacion_dia = Empleado_programacion::with('programacion_empleado_turnos')->where('empleado_id', $empleado->id)->where('asiste', 1)->whereDate('fecha_inicio', '<=', $fecha_actual)->whereDate('fecha_fin', '>=', $fecha_actual)->first();
                
                //tiene programacion el dia
                if($programacion_dia) {
                    //tiene programaciones
                    $marcaciones_dia = Marcacion::where('empleado_id', $empleado->id)->whereDate('fecha', '=', $fecha_actual)->where('servicio_tipo_id', 2)->get();//2:ALIMENTACIÓN
                    //recorremos los horarios
                    foreach ($horarios as $horario) {
                        //
                        $comida_encontrado = $marcaciones_dia->where('horario_id', $horario->id)->first();
                        //
                        if($comida_encontrado) {
                            if($comida_encontrado->estado == 1) {
                                $data_empleado[] = "1";
                                $marcado++;
                            } else {
                                $data_empleado[] = "E";
                                $entregado++;
                            }
                        } else {
                            $data_empleado[] = "X";
                            $falta++;
                        }
                    }

                    $empleado_turno_id = $this->get_turno($empleado, $fecha_actual, $programacion_dia);

                    //si el empleado es turno noche
                    if($empleado_turno_id == $turno_noche) {
                        //fuera de horario
                        $comida_adicional = $marcaciones_dia->whereNull('horario_id')->first();
                        if($comida_adicional) {
                            if($comida_adicional->estado == 1) {
                                $data_empleado[] = "1";
                                $marcado++;
                            } else {
                                $data_empleado[] = "E";
                                $entregado++;
                            }
                        } else {
                            $data_empleado[] = "X";
                            $falta++;
                        }
                    } else {
                        $data_empleado[] = "";
                    } 

                } else {//el dia no tiene programacion

                    $programacion_antes = Empleado_programacion::with('programacion_empleado_turnos')->where('empleado_id', $empleado->id)->where('asiste', 1)->where('fecha_inicio', '=', $fecha_actual->copy()->addDays(1))->first();
                    $programacion_despues = Empleado_programacion::with('programacion_empleado_turnos')->where('empleado_id', $empleado->id)->where('asiste', 1)->where('fecha_fin', '=', $fecha_actual->copy()->subDays(1))->first();
                    
                    //tiene programacion un dia antes
                    if($programacion_antes) {
                        //maracione de alimientacion del dia anterior a la programacion
                        $marcaciones_dia = Marcacion::where('empleado_id', $empleado->id)->whereDate('fecha', '=', $fecha_actual)->where('servicio_tipo_id', 2)->get();//2:ALIMENTACIÓN
                        
                        foreach ($horarios as $horario) {
                            //
                            if($horario->id == $horario_cena) {
                                //
                                $comida_encontrado = $marcaciones_dia->where('horario_id', $horario->id)->first();

                                if($comida_encontrado) {
                                    if($comida_encontrado->estado == 1) {
                                        $data_empleado[] = "1";
                                        $marcado++;
                                    } else {
                                        $data_empleado[] = "E";
                                        $entregado++;
                                    }

                                } else {
                                    $data_empleado[] = "X";
                                    $falta++;
                                }
                                
                            } else {
                                $data_empleado[] = "";
                            } 
                        } 

                        //ran
                        $data_empleado[] = "";

                    } elseif($programacion_despues) {//tiene programacion un dia despues

                        $empleado_turno_id = $this->get_turno($empleado, $fecha_actual, $programacion_despues);

                        if($empleado_turno_id == $turno_noche) {

                            //maraciones de alimientacion del dia despues a la programacion
                            $marcaciones_dia = Marcacion::where('empleado_id', $empleado->id)->whereDate('fecha', '=', $fecha_actual)->where('servicio_tipo_id', 2)->get();//2:ALIMENTACIÓN
                            
                            foreach ($horarios as $horario) {
                                //
                                if($horario->id == $horario_desayuno) {
                                    //
                                    $comida_encontrado = $marcaciones_dia->where('horario_id', $horario->id)->first();

                                    if($comida_encontrado) {
                                        if($comida_encontrado->estado == 1) {
                                            $data_empleado[] = "1";
                                            $marcado++;
                                        } else {
                                            $data_empleado[] = "E";
                                            $entregado++;
                                        }

                                    } else {
                                        $data_empleado[] = "X";
                                        $falta++;
                                    }
                                    
                                } else {
                                    $data_empleado[] = "";
                                } 
                            } 

                            //ran
                            $data_empleado[] = "";

                        } else {
                            //des, alm, cen
                            foreach ($horarios as $horario) {
                                $data_empleado[] = "";
                            }

                            //ran
                            $data_empleado[] = "";
                        } 

                    } else {
                        //des, alm, cen
                        foreach ($horarios as $horario) {
                            $data_empleado[] = "";
                        }

                        //ran
                        $data_empleado[] = "";
                    }                    
                }                

                $fecha_actual->addDays(1);
            }

            //totales            
            $data_empleado[] = strval($marcado);
            $data_empleado[] = strval($falta);
            $data_empleado[] = strval($entregado);
            $data_empleado[] = strval($marcado + $falta + $entregado);

            $resultado[] = $data_empleado;
            $cont_empleados++;
        }

        //
        $filas += $cont_empleados;
        
        $ahora = Carbon::now();

        $rango = 'A1:'.$this->indiceAExcel($columnas - 1).$filas;  

        $combinaciones = array();
        for ($i=0; $i < $cont_fila_dias ; $i+= 4) { 
            $combinaciones[] = $this->indiceAExcel(12 + $i).'2:'.$this->indiceAExcel(12 + $i + 3).'2';
        }

        $estilos = array(
            "borde" => $rango,
            "cabecera" => 'A1:'.$this->indiceAExcel($columnas - 1).'3',
            "combinar" => array(
                'A1:'.$this->indiceAExcel(11).'1',//alimentacion
                'A2:'.$this->indiceAExcel(11).'2',//empleado
                ...$combinaciones,//dias 
                $this->indiceAExcel(12).'1:'.$this->indiceAExcel(12 + $cont_fila_dias + 2).'1',
                $this->indiceAExcel(12 + $cont_fila_dias).'2:'.$this->indiceAExcel($columnas - 1).'2'//resumen
            )
        );

        return Excel::download(new GenericoExport($resultado, $estilos), 'SERVICIOS-ALIMENTACION-'.$ahora->format('YmdHi').'.xlsx');
    }

    function get_turno($empleado, $dia, $programacion) {
        $res = 2;//turno noche
        if($empleado->turno_id == 3) {//turno d/n
            foreach ($programacion->programacion_empleado_turnos as $empleado_turno) {
                if($dia->gte($empleado_turno->fecha_inicio) && $dia->lte($empleado_turno->fecha_fin)) {
                    $res = $empleado_turno->turno_id;
                    break;
                }
            }
        } else {
            $res = $empleado->turno_id;
        }
        return $res;
    }

    function indiceAExcel($indice) {
        $resultado = '';
        while ($indice >= 0) {
            $resultado = chr($indice % 26 + 65) . $resultado;
            $indice = intval($indice / 26) - 1;
        }
        return $resultado;
    }
    
}


