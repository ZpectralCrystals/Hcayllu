@extends('layouts.admin')
@section('titulo', 'Programación de visitante')

@section('css')
<link href="{{ asset('css/month_picker.css') }}" rel="stylesheet"/>     
<link href="{{ asset('css/calendario.css') }}" rel="stylesheet"/> 
@endsection

@section('js')
<script src="{{ asset('js/month_picker.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script src="{{ asset('js/jc_calendario_v1.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script>   
    var elVisitante = {{ $empleado->id }};
</script>
<script src="{{ asset('js/administrativo/actividades/programacion_visitante.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item">Actividades</li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/actividades/visitantes') }}">Visitante</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Programación</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Programación de visitante
                </h2>
            </div> 
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">        
                    <a href="{{ url('admin/actividades/visitantes') }}" class="btn btn-responsivo">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
	                    <span class="btn-texto">Regresar</span> 
                    </a>  
                    <button onclick="nuevo();" class="btn btn-primary btn-responsivo">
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
            </div>
            <div class="col-md-4">  
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title">Visitante</div>
                    </div>  
                    <div class="card-body">
                        <dl class="mb-2">                            
                            <dt>Nombre</dt>
                            <dd>{{ $empleado->nombre }}</dd>                            
                        </dl>                       
                    </div>
                </div> 
                <div class="mb-3" style="font-size: 11px; line-height: 11px;">
                    <div class="d-inline-block pe-3 pb-1">
                        <div class="d-flex align-items-center">
                            <span class="box_estado asiste esperado"></span>
                            <span class="ps-1">ASISTE SEGUN PROGRAMACIÓN</span>
                        </div>  
                    </div>                             
                </div> 
            </div>
        </div>  
    </div>
</div>
@endsection

@section('modal')
<!-- MODAL AGREGAR PROGRAMACION -->
<div id="editar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="titulo" class="modal-title">Nueva programación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_editar" class="modal-body">                 
                <div class="row">
                    <div class="col-md-4 form-group form-required mb-3">
                        <label class="form-label">Fecha inicio</label>
                        <input id="fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190">
                    </div>
                    <div class="col-md-4 form-group form-required mb-3">
                        <label class="form-label">Fecha fin</label>
                        <input id="fecha_fin" type="text" class="form-control validar_fecha validar_fecha_mayor:fecha_inicio" placeholder="dd/mm/yyyy" maxlength="190">
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Dias</label>
                        <input id="dias" type="text" class="form-control" placeholder="" disabled>
                    </div>
                </div>
                <div id="servicios" class="form-group form-false-required mb-3">
                    <div class="form-label">Servicios</div>
                    @foreach ($servicios as $servicio)
                    <label class="form-check form-check-inline">
                        <input id="{{ "serv_".$servicio->id }}" class="form-check-input" value="{{ $servicio->id }}" type="checkbox">
                        <span class="form-check-label">{{ $servicio->nombre }}</span>
                    </label>   
                    @endforeach
                </div> 
                <div class="alert alert-warning mb-0" role="alert">	
                    <div class="d-flex">
                        <div>
                            <!-- Download SVG icon from http://tabler.io/icons/icon/info-circle -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon icon-2"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path><path d="M12 9h.01"></path><path d="M11 12h1v4h1"></path></svg>              
                        </div>
                        <div>
                            Las <b>fechas de inicio y fin</b> no deben coincidir con alguna otra programación
                        </div>
                    </div>                    
                </div>
                <div id="cargando_programar" class="cargando">
                    <div class="text-center pt-4">
                      <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                    </div>
                </div>
            </div>   
            <div class="modal-footer">   
                <div>
                    <button id="eliminar_programacion" class="btn btn-danger" onclick="eliminar_programacion();">
                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                        Eliminar
                    </button>
                </div>                
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button id="guardar_reprogramacion" type="button" class="btn btn-primary" onclick="guardar_programacion()">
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