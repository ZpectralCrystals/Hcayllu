var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_restricciones").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/baneo/listar",
            "type": "POST",
            "data": function ( d ) { },
            "error": default_error_handler        
        },
        "columns": [            
            { "data": "empleado.nro_documento", "orderable": false, className: "w-1",
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+full.empleado.identidad_documento.abreviatura+'</small><div class="lh-1">'+data+'</div>';
                }        
            },
            { "data": "empleado.nombre", "orderable": false, 
                render: function ( data, type, full ) {                      
                    return '<div class="lh-1">'+data+' '+full.empleado.apaterno+' '+full.empleado.amaterno+'</div>';
                }
            },
            { "data": "empleado.apaterno", "orderable": false, "visible": false},
            { "data": "empleado.amaterno", "orderable": false, "visible": false},
            { "data": "servicio_tipo.nombre", "searchable": false, "orderable": false},
            { "data": "observaciones",
                render: function ( data, type, full ) {                      
                    return '<div title="'+data+'">'+textoMax(data,30)+'</div>';
                }        
            },
            { "data": null, "orderable": false, "searchable": false, className: "w-1 text-end",
                render: function ( data, type, full ) {                      
                    return '<div class="lh-1">INICIO: '+dis_fecha(full.fecha_inicio)+'</div><div class="lh-1">FIN: '+dis_fecha(full.fecha_fin)+'</div>';
                }        
            },
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+                                
                                '<button class="btn btn-white btn-icon" onclick="modificar('+full.id+');" title="MODIFICAR">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7h-3a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-3" /><path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" /><line x1="16" y1="5" x2="19" y2="8" /></svg>'+
                                '</button>'+
                                '<button class="btn btn-danger btn-icon" onclick="eliminar('+full.id+');" title="ELIMINAR">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7" /><line x1="10" y1="11" x2="10" y2="17" /><line x1="14" y1="11" x2="14" y2="17" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>'+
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
    
    $("#empleado_id").select2({
        dropdownParent: $('#editar'),
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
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
    });

    $("#fecha_inicio").on('input', function() {
        calcular_dias();
    });

    $("#fecha_fin").on('input', function() {
        calcular_dias();
    });

    const fecha_inicio = document.getElementById('fecha_inicio');
    const datepicker_fecha_inicio = new Datepicker(fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const fecha_fin = document.getElementById('fecha_fin');
    const datepicker_fecha_fin = new Datepicker(fecha_fin, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });
});

function nuevo() 
{
    editItem = 0;
    $("#titulo_editar").html("Nuevo registro"); 
    limpiar('#form_editar');
    vaciar('#form_editar');
    $("#empleado_id").prop('disabled', false);
    $("#empleado_id").val(0);   
    $("#empleado_id").trigger('change');     
    $("#servicio_tipo_id").val(0);
    $('#estado').prop('checked', true);
    $("#editar").modal("show");
}

function modificar(iditem) 
{
    editItem = iditem;
    limpiar('#form_editar');
    vaciar('#form_editar');

    var data = tabla.rows().data();
    var objitem = elementId(iditem, data);

    if(objitem != null)
    {
        $("#empleado_id").select2("trigger", "select", {
            data: { id: objitem.empleado_id, text: objitem.empleado.nro_documento+' - '+objitem.empleado.nombre+' '+objitem.empleado.apaterno+' '+objitem.empleado.amaterno }
        });
        $("#empleado_id").prop('disabled', true);
        $("#servicio_tipo_id").val(objitem.servicio_tipo_id);
        $("#fecha_inicio").val(dis_fecha(objitem.fecha_inicio)); 
        $("#fecha_fin").val(dis_fecha(objitem.fecha_fin));     
        $("#dias").val(dif_dias(new Date(objitem.fecha_inicio), new Date(objitem.fecha_fin))); 
        $("#observaciones").val(safeText(objitem.observaciones)); 
        $("#titulo_editar").html("Modificar registro"); 
        $("#editar").modal("show");
    }
    else
        alert("No se encontro el item");          
}

//Diferencian en dias
function dif_dias(fecha1, fecha2) {
    var dias = fecha2.getTime() - fecha1.getTime();
    return ceros((Math.floor(dias / (1000 * 60 * 60 * 24)) + 1), 2);
}

function calcular_dias() {
    if(validar('#form_editar')) {
        $("#dias").val(dif_dias(new Date(db_fecha($("#fecha_inicio").val())+' 00:00:00'), new Date(db_fecha($("#fecha_fin").val())+' 00:00:00')));
    } else {
        $("#dias").val('-');
    }  
}

function guardar() 
{
    if(validar('#form_editar'))
    {
        $("#editar").modal("hide");
        $("#cargando_pagina").show();  

        if(editItem == 0)//nuevo
        {
            $.ajax({
                type: "POST",
                url: default_server+"/json/baneo/nuevo",
                data: {
                    empleado_id: $("#empleado_id").val(),
                    servicio_tipo_id: $("#servicio_tipo_id").val(),
                    fecha_inicio: db_fecha($("#fecha_inicio").val()),
                    fecha_fin: db_fecha($("#fecha_fin").val()),
                    observaciones: safeText($("#observaciones").val())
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
        else
        {
            $.ajax({
                type: "POST",
                url: default_server+"/json/baneo/"+editItem+"/modificar",
                data: {                   
                    servicio_tipo_id: $("#servicio_tipo_id").val(),
                    fecha_inicio: db_fecha($("#fecha_inicio").val()),
                    fecha_fin: db_fecha($("#fecha_fin").val()),
                    observaciones: safeText($("#observaciones").val())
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
}


function eliminar(iditem) {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/baneo/"+iditem+"/eliminar",        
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

