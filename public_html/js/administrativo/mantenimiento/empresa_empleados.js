var tabla;
var editItem = 0;

var empleados_print = [];

const default_tab = document.querySelector('#myTab li:first-child button');

$( document ).ready(function() {

    tabla = $("#t_empleados").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/empresa/empleado/listar",
            "type": "POST",
            "data": function ( d ) {
                d.proyecto_id = $("#proyecto_select").val();
                d.guardiania_id = $("#guardiania_select").val();
                d.categoria_id = $("#categoria_select").val();
                d.turno_id = $("#turno_select").val();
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
            { "data": "guardiania.nombre", "orderable": false,
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+(full.turno != null ? full.turno.nombre : '')+'</small><div class="lh-1">'+safeText(data)+'</div>';
                }
            },
            { "data": "codigo", "searchable": false, "orderable": false, className: "w-1 text-center",
                render: function ( data, type, full ) {  
                    if(full.codigo != null) {
                        return '<a href="javascript:void(0);" onclick="agregar_empleado_print('+full.id+',\''+full.nombre+' '+full.apaterno+' '+full.amaterno+'\');" class="btn btn-icon" title="IMPRIMIR QR">'+
                            '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-qrcode"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M7 17l0 .01" /><path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M7 7l0 .01" /><path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M17 7l0 .01" /><path d="M14 14l3 0" /><path d="M20 14l0 .01" /><path d="M14 14l0 3" /><path d="M14 20l3 0" /><path d="M17 17l3 0" /><path d="M20 17l0 3" /></svg>'+
                        '</a>';
                    } else {
                        return '';
                    }                    
                }
            },
            { "data": "estado", "searchable": false, className: "w-1 text-center",
                render: function ( data, type, full ) {                      
                    if(data == 1)
                        return '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M9 11l3 3l8 -8"></path><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path></svg>';
                    else
                        return '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-x text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z"></path><path d="M9 9l6 6m0 -6l-6 6"></path></svg>';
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
    
    $('#departamento_id').on('change', function() {        
        var item = $('#departamento_id').val();
        $('#provincia_id').html('<option value="0">Seleccione...</option>');
        if(item != 0) {
            for (let i = 0; i < provincias.length; i++) {
                if(provincias[i].departamento_id == item)
                $('#provincia_id').append('<option value="'+provincias[i].id+'">'+provincias[i].nombre+'</option>');
            }
        }  
        $("#provincia_id").trigger('change');           
    });

    $('#provincia_id').on('change', function() {        
        var item = $('#provincia_id').val();
        $('#distrito_id').html('<option value="0">Seleccione...</option>');
        if(item != 0) {
            for (let i = 0; i < distritos.length; i++) {
                if(distritos[i].provincia_id == item)
                $('#distrito_id').append('<option value="'+distritos[i].id+'">'+distritos[i].nombre+'</option>');
            }
        }  
        $("#distrito_id").trigger('change');           
    });

    $('#proyecto_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#guardiania_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#categoria_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#turno_select').on('change', function() {        
        tabla.ajax.reload();        
    });

});

function nuevo() 
{
    editItem = 0;
    $("#titulo_editar").html("Nuevo registro"); 
    limpiar('#form_editar');
    vaciar('#form_editar');     
    $("#identidad_documento_id").val(0);   
    $("#departamento_id").val(0);
    $("#departamento_id").trigger('change');  
    $("#sexo").val(0);
    $("#civil").val(0); 
    $("#proyecto_id").val(0);
    $("#sede_id").val(0); 
    $("#area_id").val(0);   
    $("#categoria_id").val(0);   
    $("#guardiania_id").val(0);     
    $("#turno_id").val(0);      
    $('#estado').prop('checked', true);
    bootstrap.Tab.getInstance(default_tab).show();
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
        $("#identidad_documento_id").val(objitem.identidad_documento_id);
        $("#nro_documento").val(objitem.nro_documento);
        $("#nombre").val(objitem.nombre);
        $("#apaterno").val(objitem.apaterno);
        $("#amaterno").val(objitem.amaterno);
        $("#telefono").val(objitem.telefono);
        $("#tel_referencia").val(objitem.tel_referencia);
        $("#correo").val(objitem.correo);
        $("#departamento_id").val(objitem.departamento_id ? objitem.departamento_id : 0);
        $("#departamento_id").trigger('change');
        $("#provincia_id").val(objitem.provincia_id ? objitem.provincia_id : 0);
        $("#provincia_id").trigger('change');
        $("#distrito_id").val(objitem.distrito_id ? objitem.distrito_id : 0);
        $("#direccion").val(objitem.direccion);
        $("#dir_referencia").val(objitem.dir_referencia);
        $("#nacimiento").val(dis_fecha(objitem.nacimiento));
        $("#sexo").val(objitem.sexo ? objitem.sexo : 0);
        $("#civil").val(objitem.civil ? objitem.civil : 0); 
        $("#proyecto_id").val(objitem.proyecto_id ? objitem.proyecto_id : 0);
        $("#sede_id").val(objitem.sede_id ? objitem.sede_id : 0);
        $("#area_id").val(objitem.area_id ? objitem.area_id : 0);
        $("#categoria_id").val(objitem.categoria_id ? objitem.categoria_id : 0);
        $("#cargo").val(objitem.cargo);
        $("#guardiania_id").val(objitem.guardiania_id ? objitem.guardiania_id : 0);
        $("#turno_id").val(objitem.turno_id ? objitem.turno_id : 0);
        $("#fecha_inicio").val(dis_fecha(objitem.fecha_inicio));
        $("#fecha_fin").val(dis_fecha(objitem.fecha_fin));        
        $('#estado').prop('checked', (objitem.estado == 1));
        $("#titulo_editar").html("Modificar registro"); 
        bootstrap.Tab.getInstance(default_tab).show();
        $("#editar").modal("show");
    }
    else
        alert("No se encontro el item");          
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
                url: default_server+"/json/empresa/empleado/nuevo",
                data: {
                    identidad_documento_id: $("#identidad_documento_id").val(),
                    nro_documento: $("#nro_documento").val(),
                    nombre: $("#nombre").val(),
                    apaterno: $("#apaterno").val(),
                    amaterno: $("#amaterno").val(),
                    telefono: $("#telefono").val(),
                    tel_referencia: $("#tel_referencia").val(),
                    correo: $("#correo").val(),
                    departamento_id: $("#departamento_id").val(),
                    provincia_id: $("#provincia_id").val(),
                    distrito_id: $("#distrito_id").val(),
                    direccion: $("#direccion").val(),
                    dir_referencia: $("#dir_referencia").val(),
                    nacimiento: db_fecha($("#nacimiento").val()),
                    sexo: $("#sexo").val(),
                    civil: $("#civil").val(), 
                    proyecto_id: $("#proyecto_id").val(),
                    sede_id: $("#sede_id").val(),
                    area_id: $("#area_id").val(),
                    categoria_id: $("#categoria_id").val(),
                    cargo: $("#cargo").val(),
                    guardiania_id: $("#guardiania_id").val(),
                    turno_id: $("#turno_id").val(),
                    fecha_inicio: db_fecha($("#fecha_inicio").val()),
                    fecha_fin: db_fecha($("#fecha_fin").val()),
                    estado: ($("#estado").is(':checked') ? 1 : 0 )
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
                url: default_server+"/json/empresa/empleado/"+editItem+"/modificar",
                data: {                   
                    identidad_documento_id: $("#identidad_documento_id").val(),
                    nro_documento: $("#nro_documento").val(),
                    nombre: $("#nombre").val(),
                    apaterno: $("#apaterno").val(),
                    amaterno: $("#amaterno").val(),
                    telefono: $("#telefono").val(),
                    tel_referencia: $("#tel_referencia").val(),
                    correo: $("#correo").val(),
                    departamento_id: $("#departamento_id").val(),
                    provincia_id: $("#provincia_id").val(),
                    distrito_id: $("#distrito_id").val(),
                    direccion: $("#direccion").val(),
                    dir_referencia: $("#dir_referencia").val(),
                    nacimiento: db_fecha($("#nacimiento").val()),
                    sexo: $("#sexo").val(),
                    civil: $("#civil").val(), 
                    proyecto_id: $("#proyecto_id").val(),
                    sede_id: $("#sede_id").val(),
                    area_id: $("#area_id").val(),
                    categoria_id: $("#categoria_id").val(),
                    cargo: $("#cargo").val(),
                    guardiania_id: $("#guardiania_id").val(),
                    turno_id: $("#turno_id").val(),
                    fecha_inicio: db_fecha($("#fecha_inicio").val()),
                    fecha_fin: db_fecha($("#fecha_fin").val()),
                    estado: ($("#estado").is(':checked') ? 1 : 0 )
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
    } else {
        alerta("Ingrese todos lo campos obligatorios", false);
    } 
}


function eliminar(iditem) {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/empresa/empleado/"+iditem+"/eliminar",        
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


function imprimir_qr_general() {
    var proyecto_id = $("#proyecto_select").val();
    var sede_id = $("#sede_select").val();
    var categoria_id = $("#categoria_select").val();

    var url = '/admin/imprimir/empleados/qr';

    if(empleados_print.length > 0) {      
        for (let i = 0; i < empleados_print.length; i++) {
            if(i == 0) {
                url += '?empleados[]='+empleados_print[i].id;
            } else {
                url += '&empleados[]='+empleados_print[i].id;
            }
        }
    } else {
        url += '?proyecto_id='+proyecto_id+'&sede_id='+sede_id+'&categoria_id='+categoria_id;
    }   

    window.open(default_server+url, '_blank').focus(); 
}

//------------------------
function agregar_empleado_print(id, nombre) {
    var obj = {id: id, nombre: nombre };
    var existe = empleados_print.findIndex(x => x.id == id);
    if(existe == -1) {
        empleados_print.push(obj);
    }

    render_empleado_print();
}

function render_empleado_print() {
    var html = '';
    for (let i = 0; i < empleados_print.length; i++) {
        html += '<span class="tag" style="background: #91bfdf;">'+
                    empleados_print[i].nombre+
                    '<a href="javascript:void(0);" class="btn-close" onclick="eliminar_empleado_print('+empleados_print[i].id+');"></a>'+                    
                '</span>';
    }

    $("#empleados_print_list").html(html);    
}

function eliminar_empleado_print(id) {
    var index = empleados_print.findIndex(x => x.id == id);
    if(index != -1) {
        empleados_print.splice(index, 1);
    }
    render_empleado_print();
}