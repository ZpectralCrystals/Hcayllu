@extends('layouts.admin')
@section('titulo', 'Proveedor - Empleados')

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script>
    const elProveedor = {{ $proveedor->id }};
    const provincias = {!! $provincias !!};
    const distritos = {!! $distritos !!};
</script>
<script src="{{ asset('js/administrativo/mantenimiento/proveedor_empleados.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item"><a href="{{ url('admin/mantenimiento/proveedores') }}">Provedores</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Empleados</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Empleados de {{$proveedor->razon_social}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">        
                    <a href="{{ url('admin/mantenimiento/proveedores') }}" class="btn btn-responsivo">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
	                    <span class="btn-texto">Regresar</span> 
                    </a>              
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
                        <table id="t_empleado" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>                                    
                                    <th>DOCUMENTO</th>
                                    <th>NOMBRE</th>
                                    <th>A. PATERNO</th>
                                    <th>A. MATERNO</th>
                                    <th>TELÉFONO</th>
                                    <th>ESTADO</th>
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
            <div id="form_editar" class="modal-body pb-1"> 
                <div class="form-group mb-3 form-required">
                        <label class="form-label">Sede</label>
                        <select id="sede" class="form-select validar_select">
                            <option value="0">Seleccione...</option>
                            @foreach ($sedes as $sede)
                                <option value="{{ $sede->id }}">{{ $sede->abreviatura }} - {{ $sede->nombre }}</option>
                            @endforeach     
                        </select>
                </div>       
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Tipo de documento</label>
                        <select id="documento_tipo_id" class="form-select validar_select">
                            <option value="0">Seleccione...</option>
                            @foreach ($documento_tipos as $documento_tipo)
                                <option value="{{ $documento_tipo->id }}">{{ $documento_tipo->abreviatura }} - {{ $documento_tipo->nombre }}</option>
                            @endforeach     
                        </select>
                    </div>
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Nro de Documento</label>
                        <input id="nro_documento" type="text" class="form-control validar_numero" autocomplete="off">
                    </div>	
                </div>
                <div class="form-group mb-3 form-required">
                    <label class="form-label">Nombres</label>
                    <input id="nombre" type="text" class="form-control mayuscula" autocomplete="off">
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Apellido paterno</label>
                        <input id="apaterno" type="text" class="form-control mayuscula" autocomplete="off">
                    </div>
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Apellido materno</label>
                        <input id="amaterno" type="text" class="form-control mayuscula" autocomplete="off">
                    </div>							
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Departamento</label>
                        <select id="departamento_id" class="form-select">
                            <option value="0">Seleccione...</option>
                            @foreach ($departamentos as $departamento)
                            <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                            @endforeach     
                        </select>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Provincia</label>
                        <select id="provincia_id" class="form-select">
                            <option value="0">Seleccione...</option>	
                        </select>
                    </div>	
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Distrito</label>
                        <select id="distrito_id" class="form-select">
                            <option value="0">Seleccione...</option>	
                        </select>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Correo</label>
                        <input id="correo" type="text" class="form-control validar_correo" placeholder="" maxlength="190">
                    </div> 
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Dirección</label>
                        <input id="direccion" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Referencia de dirección</label>
                        <input id="direccion_ref" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                    </div>
                </div>
                <div class="row">  
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Teléfono</label>
                        <input id="telefono" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Teléfono de referencia</label>
                        <input id="telefono_ref" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                    </div>
                </div> 
                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Fecha de Nacimiento</label>
                        <input id="nacimiento" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190">
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Sexo</label>
                        <select id="sexo" class="form-select">
                            <option value="0">Seleccione...</option>
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Estado civil</label>
                        <select id="civil" class="form-select">
                            <option value="0">Seleccione...</option>
                            <option value="S">Soltero/a</option>
                            <option value="C">Casado/a</option>
                            <option value="D">Divorciado/a</option>
                            <option value="V">Viudo/a</option>
                        </select>
                    </div>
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