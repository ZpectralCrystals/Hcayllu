@extends('layouts.admin')
@section('titulo', 'Programación de visitantes')

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/actividades/visitantes.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Visitantes</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Programación de visitantes
                </h2>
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
                        <table id="t_visitantes" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>
                                    <th>NOMBRE</th>                                  
                                    <th>PROGRAMACIÓN</th>
                                    <th>ACCIONES</th>     
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3">Cargando...</td>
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