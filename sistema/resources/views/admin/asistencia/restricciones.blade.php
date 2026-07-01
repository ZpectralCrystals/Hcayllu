@extends('layouts.admin')
@section('titulo', 'Restricciones de servicios')

@section('css')
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/select2fix.css?v='.config('app.version')) }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/select2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/asistencia/restricciones.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Restricciones</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Restricciones de servicios
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">                   
                    <button onclick="nuevo();"  class="btn btn-primary btn-responsivo">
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
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div id="t_principal">
                        <table id="t_restricciones" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>
                                    <th>DOCUMENTO</th>
                                    <th>EMPLEADO</th>
                                    <th></th>
                                    <th></th>
                                    <th>SERVICIO</th>
                                    <th>OBSERVACIONES</th>
                                    <th>FECHA</th>                                                                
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
<!-- MODAL MODIFICAR -->
<div id="editar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="titulo_editar" class="modal-title">Nuevo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_editar" class="modal-body">  
                <div class="form-group form-required mb-3">
                    <label class="form-label">Empleado</label>
                    <select id="empleado_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>                        
                    </select>
                </div> 
                <div class="form-group form-required mb-3">
                    <label class="form-label">Tipo de servicio</label>
                    <select id="servicio_tipo_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>
                        @foreach ($servicio_tipos as $servicio_tipo)
                            <option value="{{ $servicio_tipo->id }}">{{ $servicio_tipo->nombre }}</option>                            
                        @endforeach
                    </select>
                </div> 
                <div class="row">
                    <div class="col-md-4 form-group form-required mb-3">
                        <label class="form-label">Fecha inicio</label>
                        <input id="fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190" autocomplete="off">
                    </div>
                    <div class="col-md-4 form-group form-required mb-3">
                        <label class="form-label">Fecha fin</label>
                        <input id="fecha_fin" type="text" class="form-control validar_fecha validar_fecha_mayor:fecha_inicio" placeholder="dd/mm/yyyy" maxlength="190" autocomplete="off">
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Dias</label>
                        <input id="dias" type="text" class="form-control" placeholder="" disabled>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Observaciones</label>
                    <textarea id="observaciones" class="form-control mayuscula" rows="2"></textarea>
                </div>                            
            </div>   
            <div class="modal-footer">
                <div></div>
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