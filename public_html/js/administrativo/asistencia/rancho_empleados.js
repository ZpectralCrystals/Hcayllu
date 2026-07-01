var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_empleados").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/ranchofrio/empleado/listar",
            "type": "POST",
            "data": function ( d ) {
                d.sede_id = $("#proyecto_select").val();
                d.proyecto_id = $("#sede_select").val();
                d.categoria_id = $("#categoria_select").val();
                d.programacion_estado = $("#programacion_select").val();
                d.guardiania_id = $("#guardiania_select").val();
            },
            "error": default_error_handler        
        },
        "columns": [ 
            { "data": "nro_documento",
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+full.identidad_documento.abreviatura+'</small><div class="lh-1">'+data+'</div>';
                }        
            },
            { "data": "nombre" },
            { "data": "apaterno" },
            { "data": "amaterno" },
            { "data": "cargo",
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+(full.categoria != null ? full.categoria.nombre : '')+'</small><div class="lh-1">'+safeText(data)+'</div>';
                }        
            },
            { "data": "proyecto.nombre", "orderable": false },   
            { "data": null, "searchable": false, "orderable": false,  className: "w-1",
                render: function ( data, type, full ) {                      
                   return '<small class="d-block text-muted">'+(full.turno != null ? full.turno.nombre : '')+'</small><div class="lh-1">'+(full.guardiania != null ? full.guardiania.nombre : '')+'</div>';
                }        
            },         
            { "data": null, "searchable": false, "orderable": false,  className: "w-1 text-center",
                render: function ( data, type, full ) {                      
                   return '-';
                }        
            },  
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+                                
                                '<button onclick="registrar_rancho('+full.id+');" class="btn btn-success" title="REGISTRAR">'+
                                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-basket"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M5.001 8h13.999a2 2 0 0 1 1.977 2.304l-1.255 7.152a3 3 0 0 1 -2.966 2.544h-9.512a3 3 0 0 1 -2.965 -2.544l-1.255 -7.152a2 2 0 0 1 1.977 -2.304z" /><path d="M17 10l-2 -6" /><path d="M7 10l2 -6" /></svg>'+
                                    'REGISTRAR'+
                                '</button>'+
                            '</div>';
                    return res;
                }
            }
        ],
        "dom": default_datatable_dom,
        "language": default_datatable_language,
        "initComplete" : default_datatable_buttons
    });
    
    const fecha_inicio = document.getElementById('fecha_inicio');
    const datepicker_fecha_inicio = new Datepicker(fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const fecha_final = document.getElementById('fecha_final');
    const datepicker_fecha_final = new Datepicker(fecha_final, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });
    
    $('#proyecto_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#sede_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#categoria_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#programacion_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#guardiania_select').on('change', function() {        
        tabla.ajax.reload();        
    });    

});


function registrar_rancho(ide) {        
    editItem = ide;
    var data = tabla.rows().data();
    var objitem = elementId(ide, data);

    if(objitem != null)
    {
        limpiar('#form_editar');
        vaciar('#form_editar');
        $("#empleado_seleccionado").val(objitem.nombre+' '+objitem.apaterno+' '+objitem.amaterno);           
        $("#registrar").modal("show");    
    }    
}

function registrar() {
    if(validar("#form_editar")) {       
        var url = default_server+'/admin/alimentacion/ranchofrio/registro?empleado[]='+editItem+'&inicio='+db_fecha($("#fecha_inicio").val())+'&final='+db_fecha($("#fecha_final").val());
        window.location.href = url;
    }   
}