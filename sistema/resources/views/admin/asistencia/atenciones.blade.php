@extends('layouts.admin')
@section('titulo', 'Asistencia y atenciones')

@section('css')
<link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/select2fix.css?v='.config('app.version')) }}" rel="stylesheet">
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/select2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/asistencia/atenciones.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Atenciones</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Asistencia y atenciones
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list"> 
                    <button onclick="calcular();"  class="btn btn-purple btn-responsivo">
	                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calculator"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 3m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" /><path d="M8 7m0 1a1 1 0 0 1 1 -1h6a1 1 0 0 1 1 1v1a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1 -1z" /><path d="M8 14l0 .01" /><path d="M12 14l0 .01" /><path d="M16 14l0 .01" /><path d="M8 17l0 .01" /><path d="M12 17l0 .01" /><path d="M16 17l0 .01" /></svg>
                        <span class="btn-texto">Calcular</span> 
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-2 bg_header">
                        <div class="w-100">
                            <div class="row">                                
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">PROYECTO</div>
                                    <select id="proyecto_select" class="form-select">
                                        <option value="0">PROYECTO - TODOS</option>
                                        @foreach ($proyectos as $proyecto)
                                        <option value="{{ $proyecto->id }}">{{ $proyecto->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">SEDE</div>
                                    <select id="sede_select" class="form-select">
                                        <option value="0">SEDE - TODOS</option>
                                        @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}">{{ $sede->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 select_label_container mb-2">
                                    <div class="select_label_min">EMPLEADO</div>
                                    <select id="empleado_select" class="form-select" title="EMPLEADO"></select>
                                </div>                                                       
                            </div>
                        </div>
                    </div>
                    <div id="t_principal">
                        <table id="t_empleados" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>
                                    <th>DOCUMENTO</th>
                                    <th>NOMBRE</th>
                                    <th>A. PATERNO</th>
                                    <th>A. MATERNO</th>
                                    <th>PROYECTO</th>  
                                    <th>SEDE</th>                                        
                                    <th>CARGO</th>
                                    <th>ACCIONES</th>    
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="8">Cargando...</td>
                                </tr>
                            </tbody>
                        </table>   
                    </div>                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
<!-- MODAL CALCULAR -->
<div id="calcular" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Calcular asistencia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_calcular" class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Fecha inicio</label>
                        <input id="fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Fecha final</label>
                        <input id="fecha_final" type="text" class="form-control validar_fecha validar_fecha_mayor:fecha_inicio" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>                   
                </div>                       
            </div>   
            <div class="modal-footer">               
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="iniciar_calcular()">                   
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-settings"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
                    Calcular
                </button>
            </div>       
        </div>
    </div>
</div>
@endsection