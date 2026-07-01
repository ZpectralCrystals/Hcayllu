@extends('layouts.admin')
@section('titulo', 'Asistencia de empleado')

@section('css')
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet">
<link href="{{ asset('css/month_picker.css') }}" rel="stylesheet"/>     
<link href="{{ asset('css/calendario2.css') }}" rel="stylesheet"/> 
@endsection

@section('js')
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/month_picker.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script src="{{ asset('js/jc_calendario_v4.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script>   
    var elEmpleado = {{ $empleado->id }};
    var empleadoNombre = "{{ $empleado->nombre.' '.$empleado->apaterno.' '.$empleado->amaterno }}";
</script>
<script src="{{ asset('js/administrativo/asistencia/atencion_programada.js?v='.config('app.version')) }}" type="text/javascript"></script>
@endsection
@section('contenido')
<div class="container-xl"> 
    <!-- Page title -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <div class="mb-0">
                    <ol class="breadcrumb" aria-label="breadcrumbs">
                        <li class="breadcrumb-item"><a href="{{ url('admin') }}">Inicio</a></li>
                        <li class="breadcrumb-item">Asistencia</li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/asistencia/atenciones') }}">Atenciones</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Empleado</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Asistencia de empleado
                </h2>
            </div> 
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">        
                    <a href="{{ url('admin/asistencia/atenciones') }}" class="btn btn-responsivo">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
	                    <span class="btn-texto">Regresar</span> 
                    </a>  
                    <button onclick="nuevo()" class="btn btn-success btn-responsivo">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                        <span class="btn-texto">Agregar</span> 
                    </button>                  
                </div>
            </div>           
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-md-8">  
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title">Calendario</div>
                        <div class="card-actions">
                            <input type="hidden" id="mes" value="">                                                                        
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="calendario"></div>
                    </div>
                    <div id="cargando_programacion" class="cargando">
                        <div class="text-center pt-4">
                          <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                        </div>
                    </div>
                </div> 
                <div>
                    @foreach ($estados as $estado)
                    <div class="d-inline-block pe-3 pb-1">
                        <div class="d-flex align-items-center">
                            <span class="box_estado_asist" style="background-color: {{ $estado->color }}; color: {{ $estado->color_text }};">
                                {{ $estado->abreviatura }}
                            </span>
                            <span class="ps-1">{{ $estado->nombre }}</span>
                        </div>  
                    </div>
                    @endforeach                    
                </div> 
            </div>
            <div class="col-md-4">  
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title">Empleado</div>
                    </div>  
                    <div class="card-body">
                        <dl class="mb-2">
                            <dt>N° de documento</dt>
                            <dd>{{ $empleado->identidad_documento->abreviatura.': '.$empleado->nro_documento }}</dd>
                            <dt>Nombre</dt>
                            <dd>{{ $empleado->nombre.' '.$empleado->apaterno.' '.$empleado->amaterno }}</dd>
                            <dt>Cargo</dt>
                            <dd>{{ ($empleado->categoria != null ? $empleado->categoria->nombre.': ':'').$empleado->cargo }}</dd>
                        </dl>
                        <div class="row">
                            <dl class="col-6 mb-2">
                                <dt>Guardia</dt>
                                <dd>{{ $empleado->guardiania->nombre }}</dd>
                            </dl>
                            <dl class="col-6 mb-2">
                                <dt>Turno</dt>
                                <dd>{{ $empleado->turno->nombre }}</dd>
                            </dl>
                        </div>
                        <dl class="mb-2">
                            <dt>Proyecto</dt>
                            <dd>{{ $empleado->proyecto->nombre }}</dd>
                            <dt>Sede</dt>
                            <dd>{{ $empleado->sede->nombre }}</dd>
                        </dl>
                    </div>
                </div>  
            </div>
        </div>  
    </div>
</div>
@endsection

@section('modal')
<!-- MODAL ASISTENCIA -->
<div id="editar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="titulo_editar" class="modal-title">Nuevo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_editar" class="modal-body">  
                <div class="form-group mb-3">
                    <label class="form-label">Empleado</label>
                    <input id="empleado" type="text" class="form-control" placeholder="" disabled>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group form-required mb-3">
                        <label class="form-label">Fecha</label>
                        <input id="fecha" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190" autocomplete="off">
                    </div>
                    <div class="col-md-8 form-group form-required mb-3">
                        <label class="form-label">Estado</label>
                        <select id="guardiania_estado_id" class="form-select validar_select">
                            <option value="0">Seleccione...</option>
                            @foreach ($estados as $estado)
                            <option value="{{ $estado->id }}">{{ $estado->nombre }} ({{ $estado->abreviatura }})</option>
                            @endforeach                            
                        </select>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Programación</label>
                    <input id="programacion" type="text" class="form-control" placeholder="AUTODETECTAR" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Observaciones</label>
                    <textarea id="observaciones" class="form-control mayuscula" rows="2"></textarea>
                </div> 
            </div>   
            <div class="modal-footer">                
                <div>
                    <button id="eliminar" class="btn btn-danger" onclick="eliminar();">
                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                        Eliminar
                    </button>
                </div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar()">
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