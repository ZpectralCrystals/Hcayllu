@extends('layouts.admin')
@section('titulo', 'Asignación de hospedaje')

@section('css')
<link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/select2fix.css?v='.config('app.version')) }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/select2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/actividades/hospedaje_asignacion.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item">Hospedaje</li>
                        <li class="breadcrumb-item active" aria-current="page">Asignacióno</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Asignación de hospedaje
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
                                <div class="col-md-2 select_label_container mb-2">
                                    <div class="select_label_min">TURNO</div>
                                    <select id="turno_select" class="form-select">
                                        <option value="0">TURNO - TODOS</option>
                                        @foreach ($turnos as $turno)
                                        <option value="{{ $turno->id }}">{{ $turno->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div> 
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">ASIGNACIONES</div>
                                    <select id="asignado_select" class="form-select">
                                        <option value="0">ASIGNACIONES - TODOS</option>                                      
                                        <option value="1">ASIGNADO</option>     
                                        <option value="2">NO ASIGNADO</option>                                     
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
                                    <th>HOSPEDAJE</th>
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
<!-- MODAL ASIGNAR -->
<div id="asignar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar hospedaje</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_asignar" class="modal-body pb-1"> 
                <div class="form-group mb-3">
                    <label class="form-label">Empleado</label>
                    <input id="empleado_seleccionado" type="text" class="form-control" disabled>
                </div>               
                <div class="form-group mb-3 form-required">
                    <label class="form-label">Hospedaje</label>
                    <select id="proveedor_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>
                    </select>
                </div>                 
            </div>   
            <div class="modal-footer">
                <div></div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="registrar()">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-hotel-service"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8.5 10a1.5 1.5 0 0 1 -1.5 -1.5a5.5 5.5 0 0 1 11 0v10.5a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2c0 -1.38 .71 -2.444 1.88 -3.175l4.424 -2.765c1.055 -.66 1.696 -1.316 1.696 -2.56a2.5 2.5 0 1 0 -5 0a1.5 1.5 0 0 1 -1.5 1.5z" /></svg>
                    Registrar
                </button>
            </div>       
        </div>
    </div>
</div>
@endsection