@extends('layouts.admin')
@section('titulo', 'Rancho frio - empleados')

@section('css')
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/asistencia/rancho_empleados.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Rancho frio</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Rancho frio - empleados
                </h2>
            </div>            
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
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
                                <div class="col-md-2 select_label_container mb-2">
                                    <div class="select_label_min">CATEGORÍA</div>
                                    <select id="categoria_select" class="form-select">
                                        <option value="0">CATEGORÍA - TODOS</option>
                                        @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>  
                                <div class="col-md-2 select_label_container mb-2">
                                    <div class="select_label_min">GUARDÍA</div>
                                    <select id="guardiania_select" class="form-select">
                                        <option value="0">GUARDÍA - TODOS</option>
                                        @foreach ($guardianias as $guardiania)
                                        <option value="{{ $guardiania->id }}">{{ $guardiania->nombre }}</option>
                                        @endforeach
                                    </select>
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
                                    <th>CARGO</th>
                                    <th>PROYECTO</th>  
                                    <th>GUARDIA</th>                                        
                                    <th>PROGRAMACIÓN</th>
                                    <th>ACCIONES</th>     
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="9">Cargando...</td>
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
<!-- MODAL REGISTRAR -->
<div id="registrar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar rancho frío</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_editar" class="modal-body pb-1"> 
                <div class="form-group mb-3">
                    <label class="form-label">Empleado</label>
                    <input id="empleado_seleccionado" type="text" class="form-control" disabled>
                </div>               
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Fecha inicio</label>
                        <input id="fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Fecha final</label>
                        <input id="fecha_final" type="text" class="form-control validar_fecha validar_fecha_mayor:fecha_inicio" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>                  
                </div>                   
            </div>   
            <div class="modal-footer">
                <div></div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="registrar()">
                   <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag-edit"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11 21h-2.426a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304h11.339a2 2 0 0 1 1.977 2.304l-.109 .707" /><path d="M9 11v-5a3 3 0 0 1 6 0v5" /><path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42 -3.39z" /></svg>
                    Registrar
                </button>
            </div>       
        </div>
    </div>
</div>
@endsection