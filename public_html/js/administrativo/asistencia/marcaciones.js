var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_marcaciones").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/marcaciones/listar",
            "type": "POST",
            "data": function ( d ) {
                d.proveedor_id = ($("#proveedor_select").val() != null ? $("#proveedor_select").val() : 0);
                d.servicio_tipo_id = $("#servicio_tipo_select").val();
                d.fecha_inicio = db_fecha($("#fecha_inicio_select").val()) + ' 00:00:00';
                d.fecha_final = db_fecha($("#fecha_final_select").val()) + ' 00:00:00';
             },
            "error": default_error_handler        
        },
        "columns": [            
            { "data": "empleado.nro_documento", "orderable": false, className: "w-1",
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+(full.empleado.identidad_documento ? full.empleado.identidad_documento.abreviatura : '-')+'</small><div class="lh-1">'+safeText(data)+'</div>';
                }        
            },
            { "data": "empleado.nombre", "orderable": false, 
                render: function ( data, type, full ) {                      
                    return '<div class="lh-1">'+data+' '+safeText(full.empleado.apaterno)+' '+safeText(full.empleado.amaterno)+'</div>';
                }
            },
            { "data": "empleado.apaterno", "orderable": false, "visible": false },
            { "data": "empleado.amaterno", "orderable": false, "visible": false },
            { "data": "servicio_tipo.nombre", "searchable": false, "orderable": false, className: "w-1",
                render: function ( data, type, full ) {   
                    if(full.servicio_tipo != null) {
                        return data;
                    } else {
                        return "ASISTENCIA";
                    }
                }
            },
            { "data": "sede.nombre", "orderable": false, "searchable": false, 
                render: function ( data, type, full ) {                      
                    return '<small class="d-block lh-1 text-muted">'+(full.proveedor != null ? full.proveedor.razon_social : '')+'</small><div class="lh-1">'+data+'</div>';
                }    
            },
            { "data": "fecha", "orderable": false, "searchable": false, className: "w-1",
                render: function ( data, type, full ) {                      
                    return '<div class="lh-1">'+dis_fecha(data)+'</div><div class="lh-1 text-muted">'+dis_solo_hora(data)+' hr</div>';
                }        
            },
            { "data": "observaciones", "orderable": false, 
                render: function ( data, type, full ) {                      
                    return '<div title="'+data+'">'+textoMax(data,30)+'</div>';
                }        
            },           
            { 
                "data": "user.siglas", "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+                                
                                '<a class="btn btn-white btn-icon" href="'+default_server+'/admin/asistencia/marcaciones/'+full.id+'/detalles" target="_blank" title="DETALLES">'+
                                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>'+
                                '</a>';
                    if(typeof soloLectura === 'undefined' || !soloLectura) {
                        res += '<button class="btn btn-danger btn-icon" onclick="eliminar('+full.id+');" title="ELIMINAR">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7" /><line x1="10" y1="11" x2="10" y2="17" /><line x1="14" y1="11" x2="14" y2="17" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>'+
                                '</button>';
                    }
                    res += '</div>';
                    return res;
                }
            }
        ],
        "dom": default_datatable_dom,
        "language": default_datatable_language,
        "initComplete" : default_datatable_buttons
    }); 

    $("#proveedor_select").select2({
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        allowClear: true,
        placeholder: "Seleccione..",
        ajax: {
            url: default_server+"/json/proveedor/buscar",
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
                        text: safeText(obj.nro_documento)+' - '+obj.razon_social
                    };
                  })
                };
            }
        }
    }).on('change', function () {
        tabla.ajax.reload();
    }); 

    if(typeof proveedorBloqueadoId !== 'undefined' && proveedorBloqueadoId) {
        var proveedor = proveedores.find(item => item.id == proveedorBloqueadoId);
        if(proveedor) {
            var option = new Option(safeText(proveedor.nro_documento)+' - '+proveedor.razon_social, proveedor.id, true, true);
            $("#proveedor_select").append(option).trigger('change');
        }
        $("#proveedor_select").prop('disabled', true);
    }

    $("#empleado_id").select2({
        dropdownParent: $('#editar'),
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",        
        placeholder: "Seleccione..",
        ajax: {
            url: default_server+"/json/empresa/empleado/buscar/general",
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
                            text: safeText(obj.nro_documento)+' - '+obj.nombre+' '+safeText(obj.apaterno)+' '+safeText(obj.amaterno),
                            turno_id: obj.turno_id
                        };
                    })
                };
            }
        }
    }).on('change', function () {
       llenar_horarios();      
    }); 
    
    const elem = document.getElementById('rango_fecha_select');
    const datepicker = new DateRangePicker(elem, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    }); 

    datepicker.element.addEventListener('changeDate', (e) => {
        tabla.ajax.reload();
    });

    $('#servicio_tipo_select').on('change', function () {
        tabla.ajax.reload();
    });

    $('#servicio_tipo_id').on('change', function () {
        var item = $('#servicio_tipo_id').val();
        $('#proveedor_id').html('<option value="0">Seleccione...</option>');
        if(item != -1) {
            for (let i = 0; i < proveedores.length; i++) {
                if(proveedores[i].servicio_tipo_id == item)
                $('#proveedor_id').append('<option value="'+proveedores[i].id+'">'+proveedores[i].razon_social+'</option>');
            }
        }  
        $("#proveedor_id").trigger('change');          
    });

    $('#proveedor_id').on('change', function() {        
        var prov_id = $('#proveedor_id').val();
        var serv_id = $('#servicio_tipo_id').val();
        $('#sede_id').html('<option value="0">Seleccione...</option>');
        if(prov_id != 0) {
            for (let i = 0; i < sedes.length; i++) {
                if(sedes[i].proveedor_id == prov_id)
                $('#sede_id').append('<option value="'+sedes[i].id+'">'+sedes[i].nombre+'</option>');
            }
        } else {
            for (let i = 0; i < sedes.length; i++) {
                if(sedes[i].asoc_tipo == 0 && sedes[i].proveedor_id == null)
                $('#sede_id').append('<option value="'+sedes[i].id+'">'+sedes[i].nombre+'</option>');
            }
        }       
    });  

    const fecha_registro = document.getElementById('fecha_registro');
    const datepicker_fecha_registro = new Datepicker(fecha_registro, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });      
    
    $('#servicio_tipo_id').on('change', function () {
        llenar_horarios();       
    });
        
});

function llenar_horarios() {
    //obtener el turno del empleado seleccionado
    var empleado_turno_id = $('#empleado_id').select2('data')[0].turno_id ?? 0;//si no tiene turno, se asigna 0
    var serv_id = $('#servicio_tipo_id').val();    
   
    $('#horario_id').html('<option value="0">Seleccione...</option>');   

    if(serv_id != -1 && empleado_turno_id != 0) {//hay un servicio seleccionado y el empleado tiene turno
        if(empleado_turno_id != 3) {// si el turno del empleado no es D/N
            if(serv_id == 0)//ASISTENCIA
            {
                for (let i = 0; i < horarios.length; i++) {
                    if(horarios[i].servicio_tipo_id == null && horarios[i].turno_id == empleado_turno_id) {
                        $('#horario_id').append('<option value="'+horarios[i].id+'">'+horarios[i].nombre+' ['+dis_hora(horarios[i].hora_inicio)+'-'+dis_hora(horarios[i].hora_fin)+']</option>');;
                    }
                }
            } 
            else if(serv_id == 2) //ALIMENTACIÓN
            {
                for (let i = 0; i < horarios.length; i++) {
                    if(horarios[i].servicio_tipo_id == serv_id && horarios[i].turno_id == null) {
                        $('#horario_id').append('<option value="'+horarios[i].id+'">'+horarios[i].nombre+' ['+dis_hora(horarios[i].hora_inicio)+'-'+dis_hora(horarios[i].hora_fin)+']</option>');;
                    }
                }
            } else {
                for (let i = 0; i < horarios.length; i++) {
                    if(horarios[i].servicio_tipo_id == serv_id && horarios[i].turno_id == empleado_turno_id) {
                        $('#horario_id').append('<option value="'+horarios[i].id+'">'+horarios[i].nombre+' ['+dis_hora(horarios[i].hora_inicio)+'-'+dis_hora(horarios[i].hora_fin)+']</option>');;
                    }
                }
            }   
        } else {

            if(serv_id == 0)//ASISTENCIA
            {
                for (let i = 0; i < horarios.length; i++) {
                    if(horarios[i].servicio_tipo_id == null) {
                        $('#horario_id').append('<option value="'+horarios[i].id+'">'+horarios[i].nombre+' ['+dis_hora(horarios[i].hora_inicio)+'-'+dis_hora(horarios[i].hora_fin)+']</option>');;
                    }
                }
            } 
            else if(serv_id == 2) //ALIMENTACIÓN
            {
                for (let i = 0; i < horarios.length; i++) {
                    if(horarios[i].servicio_tipo_id == serv_id && horarios[i].turno_id == null) {
                        $('#horario_id').append('<option value="'+horarios[i].id+'">'+horarios[i].nombre+' ['+dis_hora(horarios[i].hora_inicio)+'-'+dis_hora(horarios[i].hora_fin)+']</option>');;
                    }
                }
            } else {
                for (let i = 0; i < horarios.length; i++) {
                    if(horarios[i].servicio_tipo_id == serv_id) {
                        $('#horario_id').append('<option value="'+horarios[i].id+'">'+horarios[i].nombre+' ['+dis_hora(horarios[i].hora_inicio)+'-'+dis_hora(horarios[i].hora_fin)+']</option>');;
                    }
                }
            }  
            
        }    

    }
}


function descargar() {
    var servicio_tipo_id = $("#servicio_tipo_select").val();
    var proveedor_id = ($("#proveedor_select").val() != null ? $("#proveedor_select").val() : 0);
    var empleado_id = ($("#empleado_select").val() != null ? $("#empleado_select").val() : 0);
    var fecha_inicio = db_fecha($("#fecha_inicio_select").val()) + ' 00:00:00';
    var fecha_final = db_fecha($("#fecha_final_select").val()) + ' 00:00:00';
   
    var ruta = default_server+'/admin/asistencia/marcaciones/exportar?fecha_inicio='+fecha_inicio+'&fecha_final='+fecha_final;

    if(servicio_tipo_id != null) {
        ruta += '&servicio_tipo_id='+servicio_tipo_id;
    }

    if(proveedor_id != null) {
        ruta += '&proveedor_id='+proveedor_id;
    }

    if(empleado_id != null) {
        ruta += '&empleado_id='+empleado_id;
    }

    window.open(ruta, '_blank').focus();
}

function nuevo() 
{
    limpiar('#form_editar');
    vaciar('#form_editar');
    $("#empleado_id").val(0);   
    $("#empleado_id").trigger('change');  
    $("#servicio_tipo_id").val(-1);   
    $("#servicio_tipo_id").trigger('change');   
    $("#proveedor_id").val(0); 
    $("#sede_id").val(0); 
    $("#editar").modal("show");
}


function guardar() 
{
    if(validar('#form_editar'))
    {
        $("#editar").modal("hide");
        $("#cargando_pagina").show();  
        
        $.ajax({
            type: "POST",
            url: default_server+"/json/marcaciones/nuevo",
            data: {
                empleado_id: $("#empleado_id").val(),
                servicio_tipo_id: $("#servicio_tipo_id").val(),
                horario_id: $("#horario_id").val(),
                proveedor_id: $("#proveedor_id").val(),
                sede_id: $("#sede_id").val(),
                fecha: db_fecha($("#fecha_registro").val())+' '+$("#hora").val()+':00',
                valor_referencial: $("#valor_referencial").val(),
                observaciones: $("#observaciones").val()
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


function eliminar(iditem) {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/marcaciones/"+iditem+"/eliminar",        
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
