var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_empleados").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/programacion/empleado/listar",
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
            { "data": "ultima_programacion", "searchable": false, "orderable": false,  className: "w-1 text-center",
                render: function ( data, type, full ) {                      
                   return get_estado_programacion(data);
                }        
            },  
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+                                
                                '<a href="'+default_server+'/admin/actividades/empleados/programacion?empleado[]='+full.id+'" class="btn btn-primary" title="PROGRAMAR">'+
                                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-6.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M16 19h6" /><path d="M19 16v6" /></svg>'+
                                    'PROGRAMAR'+
                                '</a>'+
                            '</div>';
                    return res;
                }
            }
        ],
        "dom": default_datatable_dom,
        "language": default_datatable_language,
        "initComplete" : default_datatable_buttons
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

function get_estado_programacion(ultimo) {

    if(ultimo != null) {
        var fecha_fin = new Date(ultimo.fecha_fin.substring(0,10)+' 00:00:00');
        if(fecha_fin >= ampliarse) {
            return '<span class="badge bg-success-lt">PROGRAMADO</span>';
        } else {
            return '<span class="badge bg-warning-lt">REQUIERE</span>';
        }
    } else {
        return '<span class="badge bg-red-lt">PENDIENTE</span>';
    }    
}