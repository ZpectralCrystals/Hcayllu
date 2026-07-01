@extends('layouts.admin')
@section('titulo', 'Reportes')

@section('css')
<link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/select2fix.css?v='.config('app.version')) }}" rel="stylesheet">
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet">
@endsection


@section('js')
<script src="{{ asset('lib/select2/js/select2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script>
    const losProveedores = {!! $proveedores !!};
</script>
<script src="{{ asset('js/administrativo/reportes/index.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Reportes</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Reportes
                </h2>
            </div>           
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">Reportes disponibles</h3>
                    </div>                  
                    <div class="list-group list-group-flush list-group-hoverable">
                        <a href="javascript:void(0);" onclick="reporte_asistencia()" class="list-group-item list-group-item-action ">
                            <div class="row align-items-center">                            
                                <div class="col-auto">                                    
                                    <span class="avatar avatar-1">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-printer"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" /><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" /><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" /></svg>
                                    </span>                                    
                                </div>
                                <div class="col text-truncate">
                                    <div class="text-reset d-block">Resporte de asistencia de empleado</div>
                                    <div class="d-block text-secondary text-truncate mt-n1">Asistencia de empleado de la empresa por un periodo de tiempo</div>
                                </div>
                                <div class="col-auto">
                                    <div class="list-group-item-actions">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-right"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>
                                    </div>
                                </div>
                            </div>
                        </a>                       
                        <a href="javascript:void(0);" onclick="reporte_servicio_general()" class="list-group-item list-group-item-action ">
                            <div class="row align-items-center">                            
                                <div class="col-auto">                                    
                                    <span class="avatar avatar-1">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-printer"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" /><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" /><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" /></svg>
                                    </span>                                    
                                </div>
                                <div class="col text-truncate">
                                    <div class="text-reset d-block">Reporte de servicios prestados</div>
                                    <div class="d-block text-secondary text-truncate mt-n1">Servicios prestados por un proveedor por un periodo de tiempo</div>
                                </div>
                                <div class="col-auto">
                                    <div class="list-group-item-actions">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-right"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
<!-- MODAL EXPORTAR -->
<div id="asistencia" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reporte de asistencia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_asistencia" class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Proyecto</label>
                        <select id="a_proyecto_select" class="form-select">
                            <option value="0">TODOS</option>
                            @foreach ($proyectos as $proyecto)
                            <option value="{{ $proyecto->id }}">{{ $proyecto->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Sede</label>
                        <select id="a_sede_select" class="form-select">
                            <option value="0">TODOS</option>
                            @foreach ($sedes as $sede)
                            <option value="{{ $sede->id }}">{{ $sede->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Empleado</label>
                    <select id="a_empleado_select" class="form-select" placeholder="TODOS"></select>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Fecha inicio</label>
                        <input id="a_fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Fecha final</label>
                        <input id="a_fecha_final" type="text" class="form-control validar_fecha validar_fecha_mayor:a_fecha_inicio" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>                   
                </div>                       
            </div>   
            <div class="modal-footer">               
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-teal" onclick="iniciar_reporte_asistencia()">                   
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-table-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-7.5a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v7.5" /><path d="M3 10h18" /><path d="M10 3v18" /><path d="M19 16v6" /><path d="M22 19l-3 3l-3 -3" /></svg>
                    Descargar
                </button>
            </div>       
        </div>
    </div>
</div>


<!-- MODAL EXPORTAR -->
<div id="servicio_general" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reporte de servicios GENERAL</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_servicio_general" class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Servicio</label>
                        <select id="g_servicio_select" class="form-select validar_select">
                            <option value="0">Seleccione...</option>
                            @foreach ($servicio_tipos as $servicio_tipo)
                            <option value="{{ $servicio_tipo->id }}">{{ $servicio_tipo->nombre }}</option>
                            @endforeach
                        </select>
                    </div> 
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Proveedor</label>
                        <select id="g_proveedor_select" class="form-select">
                            <option value="0">Seleccione...</option>                            
                        </select>
                    </div>
                </div>                
                <div class="form-group form-false-required  mb-3">
                    <label class="form-label">Empleado / Visitante</label>
                    <select id="g_empleado_select" class="form-select " placeholder="Seleccione..."></select>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Fecha inicio</label>
                        <input id="g_fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Fecha final</label>
                        <input id="g_fecha_final" type="text" class="form-control validar_fecha validar_fecha_mayor:g_fecha_inicio" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>                   
                </div>  
                <div id="cargando_programacion_general" class="cargando">
                    <div class="text-center pt-4">
                      <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                    </div>
                </div>                     
            </div>   
            <div class="modal-footer">               
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-teal" onclick="iniciar_reporte_servicio_general()">                   
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-table-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-7.5a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v7.5" /><path d="M3 10h18" /><path d="M10 3v18" /><path d="M19 16v6" /><path d="M22 19l-3 3l-3 -3" /></svg>
                    Descargar
                </button>
            </div>       
        </div>
    </div>
</div>
@endsection