@extends('layouts.admin')
@section('titulo', 'Proveedores')

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/mantenimiento/proveedores.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item">Mantenimiento</li>
                        <li class="breadcrumb-item active" aria-current="page">Proveedores</li>
                        </ol>
                </div>
                <h2 class="page-title">
                    Proveedores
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
                    <div class="card-header pb-2 bg_header">
                        <div class="w-100">
                            <div class="row"> 
                                <div class="col-md-4 select_label_container mb-2">
                                    <div class="select_label_min">CLASE DE SERVICIO</div>
                                    <select id="servicio_clase_select" class="form-select">
                                    <option value="0">TODOS</option>
                                    @foreach ($servicio_clases as $servicio_clase)
                                        <option value="{{ $servicio_clase->id }}">{{ $servicio_clase->descripcion }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                                                           
                            </div>
                        </div>
                    </div>
                    <div id="t_principal">
                        <table id="t_transporte" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>
                                    <th>SERVICIO</th>
                                    <th>DOCUMENTO</th>
                                    <th>RAZON SOCIAL</th>
                                    <th>TELEFONO</th>
                                    <th title="SEDES">SEDES</th>
                                    <th title="EMPLEADOS">EMP.</th>                                    
                                    <th>ESTADO</th>
                                    <th>ACCIONES</th>     
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="11">Cargando...</td>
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
            <div id="form_editar" class="modal-body pb-2">                
                <div class="row">
                    <div class="col-md-12 form-group mb-3 form-required">                    
                        <label class="form-label">Tipo de servicio</label>
                        <select id="servicio_clase_id" class="form-select validar_select">
                            <option value="0">Seleccione...</option>                                        
                            @foreach ($servicio_clases as $servicio_clase)
                            <option value="{{ $servicio_clase->id }}">{{ $servicio_clase->nombre }}</option>
                            @endforeach
                        </select>                                 
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 form-group form-required mb-3">
                        <label class="form-label">Razon social</label>
                        <input id="razon_social" type="text" class="form-control mayuscula" value="" autocomplete="off">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 form-group form-required mb-3">
                        <label class="form-label">N° de documento</label>
                        <input id="nro_documento" type="text" class="form-control validar_numero" value="" autocomplete="off">
                    </div>                   					
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Teléfono</label>
                        <input id="telefono" type="text" class="form-control" value="" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Correo</label>
                        <input id="correo" type="text" class="form-control" value="" autocomplete="off">
                    </div>							
                </div>
                <div class="col-md-12 form-group mb-3">
                    <label class="form-label">Web</label>
                    <input id="web" type="text" class="form-control" value="" maxlength="190">
                </div> 
                <div class="col-md-12 form-group mb-3">
                    <label class="form-label">Dirección</label>
                    <input id="direccion" type="text" class="form-control mayuscula" value="" maxlength="190">
                </div>                                                                  
            </div>   
            <div class="modal-footer">
                <div>
                    <label class="form-check form-switch mb-0">
                        <input id="estado" class="form-check-input" type="checkbox" checked="">
                        <span class="form-check-label">Visible</span>
                    </label>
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