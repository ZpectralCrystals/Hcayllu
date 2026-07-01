@extends('layouts.admin')
@section('titulo', 'Programación de empleados')

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script>
    const ampliarse = new Date("{{ $ampliarse->format('Y-m-d').' 00:00:00' }}");
</script>
<script src="{{ asset('js/administrativo/actividades/empleados.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item">Actividades</li>
                        <li class="breadcrumb-item active" aria-current="page">Empleados</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Programación de empleados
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
                                <div class="col-md-2 select_label_container mb-2">
                                    <div class="select_label_min">PROGRAMACIÓN</div>
                                    <select id="programacion_select" class="form-select">
                                        <option value="0">PROGRAMACIÓN - TODOS</option>                                        
                                        <option value="1">YA PROGRAMADO > {{ $ampliarse->format('d/m/Y') }}</option>
                                        <option value="2">REQUIERE PROGRAMACIÓN</option>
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