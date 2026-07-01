var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_visitantes").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/programacion/visitante/listar",
            "type": "POST",
            "data": function ( d ) { },
            "error": default_error_handler        
        },
        "columns": [             
            { "data": "nombre" },                  
            { "data": "ultima_programacion", "searchable": false, "orderable": false,  className: "w-1 text-end",
                render: function ( data, type, full ) {                      
                   return get_estado_programacion(data);
                }        
            },  
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+                                 
                                '<a href="'+default_server+'/admin/actividades/visitante/'+full.id+'/programacion" class="btn btn-primary" title="PROGRAMAR">'+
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
   

});

function get_estado_programacion(ultimo) {
    if(ultimo != null) {
        var fecha_inicio = new Date(ultimo.fecha_inicio.substring(0,10)+' 00:00:00');
        var fecha_fin = new Date(ultimo.fecha_fin.substring(0,10)+' 00:00:00');
        return '<div class="lh-1">INICIO: '+dis_fecha(fecha_inicio)+'</div><div class="lh-1">FIN: '+dis_fecha(fecha_fin)+'</div>';

    } else {
        return '-';
    }   
}