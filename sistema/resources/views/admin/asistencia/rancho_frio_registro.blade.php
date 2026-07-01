@extends('layouts.admin')
@section('titulo', 'Rancho frio - registro')

@section('css')
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet"> 
<link href="{{ asset('css/rancho_frio.css') }}" rel="stylesheet"/> 
@endsection

@section('js')
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/jc_calendario_rancho.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script>   
    const losEmpleados = {!! $empleados !!};
    const fechaInicio = "{{ $fecha_inicio->format('Y-m-d') }}";
    const fechaFinal = "{{ $fecha_final->format('Y-m-d') }}";
    const losHorarios = {!! $horarios !!};
    const sedes = {!! $sedes !!};

    const turno_dia = {{ config('app.turno_dia') }}; //1
    const turno_noche = {{ config('app.turno_noche') }}; //2    
    const horario_desayuno = {{ config('app.horario_desayuno') }}; //5
    const horario_cena = {{ config('app.horario_cena') }}; //7

</script>
<script src="{{ asset('js/administrativo/asistencia/rancho_registro.js?v='.config('app.version')) }}" type="text/javascript"></script>
@endsection
@section('contenido')
<div class="container-fluid">
    <!-- Page title -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <div class="mb-0">
                    <ol class="breadcrumb" aria-label="breadcrumbs">
                        <li class="breadcrumb-item"><a href="{{ url('admin') }}">Inicio</a></li>
                        <li class="breadcrumb-item">Alimentación</li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/alimentacion/ranchofrio') }}">Rancho frio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Registro</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Rancho frio - registro
                </h2>
            </div> 
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">        
                    <a href="{{ url('admin/alimentacion/ranchofrio') }}" class="btn btn-responsivo">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
	                    <span class="btn-texto">Regresar</span> 
                    </a>                    
                </div>
            </div>           
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4">                
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title">Fechas de calendario</div>
                         <div class="card-actions">
                            <button class="btn btn-success" onclick="actualizar_fechas();">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-repeat"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-6.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v3" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h12" /><path d="M20 14l2 2h-3" /><path d="M20 18l2 -2" /><path d="M19 16a3 3 0 1 0 2 5.236" /></svg>
                                Actualizar
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">   
                                <div class="row g-3 align-items-center">
                                    <div class="col-auto">
                                        <label class="col-form-label">Inicio</label>
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control" value="{{ $fecha_inicio->format('d/m/Y')}}" disabled>
                                    </div>                                   
                                </div>                              
                            </div>
                            <div class="col-md-6 form-group mb-3">     
                                <div class="row g-3 align-items-center">
                                    <div class="col-auto">
                                        <label class="col-form-label">Final</label>
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control" value="{{ $fecha_final->format('d/m/Y')}}" disabled>
                                    </div>                                   
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>                    
            </div>
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title">Empleados seleccionados</div>
                        <div class="card-actions">
                            <button class="btn btn-success" onclick="agregar_empleado();">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-users-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4c.96 0 1.84 .338 2.53 .901" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M16 19h6" /><path d="M19 16v6" /></svg>
                                Agregar
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-striped">
                            <thead>
                                <tr>
                                    <th>NOMBRE</th>
                                    <th class="w-1">GRD</th>
                                    <th>TURNO</th>
                                    <th>PROYECTO</th>
                                    <th>SEDE</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody> 
                            @if(count($empleados) > 0)
                                @foreach ($empleados as $empleado)
                                <tr>
                                    <td>
                                        <div class="lh-1">{{ $empleado->nombre." ".$empleado->apaterno." ".$empleado->amaterno }}</div>
                                        <small class="d-block text-muted">{{ $empleado->cargo }}</small>
                                    </td>
                                    <td>{{ $empleado->guardiania->abreviatura }}</td>
                                    <td>{{ $empleado->turno->nombre }}</td>
                                    <td>{{ $empleado->proyecto->nombre }}</td>
                                    <td>{{ $empleado->sede ? $empleado->sede->nombre : "-" }}</td>
                                    <td>
                                        <div class="nowrap">
                                            <button class="btn btn-danger btn-icon" onclick="remover_empleado({{$empleado->id}});"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg></button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach                               
                            @else
                                <tr>
                                    <td colspan="6" class="text-muted">No se seleccionaron empleados</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>            
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title">Calendario</div>
                        <div class="card-actions">
                            <input type="hidden" id="mes" value="">                                                                        
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="calendario_container" class="calendario_responsive">
                            <div id="calendario"></div>                            
                        </div>
                    </div>
                    <div id="cargando_marcaciones" class="cargando" style="display: block;">
                        <div class="text-center pt-4">
                          <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                        </div>
                    </div>
                </div>                
            </div>            
        </div>
    </div>
</div>
@endsection

@section('modal')
<!-- MODAL ACTUALIZAR FECHAS -->
<div id="fechas" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Actualizar fechas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_fechas" class="modal-body pb-1">                      
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Fecha inicio</label>
                        <input id="fecha_inicio" type="text" class="form-control validar_fecha" value="{{ $fecha_inicio->format('d/m/Y')}}" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Fecha final</label>
                        <input id="fecha_final" type="text" class="form-control validar_fecha validar_fecha_mayor:fecha_inicio" value="{{ $fecha_final->format('d/m/Y')}}" autocomplete="off">
                    </div>                  
                </div>                   
            </div>   
            <div class="modal-footer">
                <div></div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="registrar_fechas()">
                   <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-repeat"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-6.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v3" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h12" /><path d="M20 14l2 2h-3" /><path d="M20 18l2 -2" /><path d="M19 16a3 3 0 1 0 2 5.236" /></svg>
                    Actualizar
                </button>
            </div>       
        </div>
    </div>
</div>

<!-- MODAL BUSCAR EMPLEADO -->
<div id="buscar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buscar empleado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">  
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="row g-2 mb-3">
                            <div class="col">
                                <input id="texto_busqueda" type="text" class="form-control" placeholder="Buscar por nombre o DNI">
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-primary btn-icon" onclick="buscar_empleado();" >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path><path d="M21 21l-6 -6"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter table-bordered">
                        <thead>
                            <tr>
                                <th>NOMBRE</th>
                                <th class="w-1">GRD</th>
                                <th>TURNO</th>
                                <th>PROYECTO</th>
                                <th>SEDE</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody id="empleado_buscar_lista" style="font-size: .8rem;">
                            <tr>
                                <td colspan="6" class="text-muted">Busque el empleado...</td>                                
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div id="cargando_busqueda" class="cargando">
                    <div class="text-center pt-4">
                      <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                    </div>
                </div>
            </div>   
            <div class="modal-footer">               
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cerrar</button>               
            </div>       
        </div>
    </div>
</div>

<!-- MODAL COMIDA -->
<div id="comida" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registro de comida</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_comida" class="modal-body pb-1"> 
                <div class="form-group mb-3 ">
                    <label class="form-label">Empleado</label>
                    <input id="comida_empleado" type="text" class="form-control" disabled>
                </div> 
                <div class="form-group mb-3">
                    <label class="form-label">Proveedor</label>
                    <select id="proveedor_id" class="form-select">
                        <option value="0">Seleccione...</option>       
                        @foreach ($proveedores as $proveedor)
                        <option value="{{ $proveedor->id }}">{{ $proveedor->razon_social }}</option>                            
                        @endforeach                
                    </select>                    
                </div>
                <div class="form-group mb-3 form-required">
                    <label class="form-label">Sede</label>
                    <select id="sede_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>
                        @foreach ($sedes as $sede)
                            @if($sede->asoc_tipo == 0 && $sede->proveedor_id == null)
                            <option value="{{ $sede->id }}">{{ $sede->nombre }}</option>  
                            @endif                          
                        @endforeach      
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Fecha</label>
                        <input id="comida_fecha" type="text" class="form-control" disabled>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Horario</label>
                        <input id="comida_horario" type="text" class="form-control" disabled>
                    </div>                    
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Marcación</label>
                        <select id="marcacion_tipo" class="form-select validar_select_1">
                            <option value="-1">Seleccione...</option>    
                            <option value="1">[1] - MARCADO</option>    
                            <option value="0">[E] - ENTREGADO</option>       
                        </select>   
                    </div>
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Hora</label>
                        <input id="hora" type="text" class="form-control validar_hora" placeholder="HH:mm" maxlength="5">
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea id="observaciones" class="form-control mayuscula"></textarea>
                </div>        
            </div>   
            <div class="modal-footer">
                <div>
                    <button id="eliminar" class="btn btn-danger" onclick="eliminar_comida();">
                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                        Eliminar
                    </button>
                </div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_comida()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"></path>
                        <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M14 4l0 4l-6 0l0 -4"></path>
                    </svg>
                    Guardar
                </button>
            </div>       
        </div>
    </div>
</div>
@endsection