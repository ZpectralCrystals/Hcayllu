var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_empleados").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/asistencia/listar",
            "type": "POST",
            "data": function ( d ) {
                d.proyecto_id = $("#proyecto_select").val();
                d.sede_id = $("#sede_select").val();
                d.empleado_id = ($("#empleado_select").val() != null ? $("#empleado_select").val() : 0); 
             },
            "error": default_error_handler        
        },
        "columns": [            
            { "data": "null", "orderable": false, "searchable": false, className: "w-1",
                render: function ( data, type, full ) { 
                    if(full.asoc_tipo==0)                     
                        return '<small class="d-block text-muted">'+full.identidad_documento.abreviatura+'</small><div class="lh-1">'+full.nro_documento+'</div>';
                    return "";
                }        
            },
            { "data": "nombre", "orderable": false },
            { "data": "apaterno", "orderable": false },
            { "data": "amaterno", "orderable": false },           
            { "data": "proyecto.nombre", "searchable": false, "orderable": false, className: "w-1",
                render: function ( data, type, full ) {                    
                    return full.proyecto != null ? full.proyecto.nombre : "-";
                }        
            },          
            { "data": "sede.nombre", "searchable": false, "orderable": false, className: "w-1",
                render: function ( data, type, full ) {                    
                    return full.sede != null ? full.sede.nombre : "-";
                }        
            },
            { "data": "cargo", "orderable": false },           
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                        var res = '<a href="'+default_server+'/admin/asistencia/atenciones/'+full.id+'/empleado" class="btn btn-primary" title="ASISTENCIA">'+
                                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4.5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M20.2 20.2l1.8 1.8" /></svg>'+
                                    'ASISTENCIA'+
                                '</a>';
                        return res;
                }
            }
        ],
        "dom": default_datatable_dom,
        "language": default_datatable_language,
        "initComplete" : default_datatable_buttons
    }); 

    $("#proyecto_select").on('change', function() {
        tabla.ajax.reload();
    });

    $("#sede_select").on('change', function() {
        tabla.ajax.reload();
    });

    $("#empleado_select").select2({
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        allowClear: true,
        placeholder: "Seleccione...",
        ajax: {
            url: default_server+"/json/empresa/empleado/buscar",
            dataType: 'json',
            type: "POST",
            quietMillis: 50,
            data: function (term) {
                return term;
            },
            processResults: function (data) {
                return {
                  results: $.map(data, function(obj) {
                    return { 
                        id: obj.id, 
                        text: obj.nro_documento+' - '+obj.nombre+' '+obj.apaterno+' '+obj.amaterno
                    };
                  })
                };
            }
        }
    }).on('change', function () {
        tabla.ajax.reload();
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

   
});

function calcular() {
    limpiar('#form_calcular');
    vaciar('#form_calcular');
    $("#calcular").modal("show");
}

function iniciar_calcular() {

    if(validar('#form_calcular'))
    {
        $("#calcular").modal("hide");
        $("#cargando_pagina").show();  
        
        $.ajax({
            type: "POST",
            url: default_server+"/json/asistencia/calcular",
            data: {
                fecha_inicio: db_fecha($("#fecha_inicio").val()) + ' 00:00:00',
                fecha_final: db_fecha($("#fecha_final").val()) + ' 00:00:00'
            },
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                tabla.ajax.reload();
            },
            error: function(error) {   
                $("#cargando_pagina").hide();              
                alerta(response_helper(error), false);      
            }
        }); 
    }        
}