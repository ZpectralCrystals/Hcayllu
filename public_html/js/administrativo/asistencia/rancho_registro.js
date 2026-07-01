var lista_busqueda = [];
var programaciones = [];
var marcaciones = [];
var editItem = null;

$( document ).ready(function() {

    $('#proveedor_id').on('change', function() {        
        var prov_id = $('#proveedor_id').val();
        $('#sede_id').html('<option value="0">Seleccione...</option>');
        if(prov_id != 0) {
            for (let i = 0; i < sedes.length; i++) {
                if(sedes[i].proveedor_id == prov_id) {
                    $('#sede_id').append('<option value="'+sedes[i].id+'">'+sedes[i].nombre+'</option>');
                }
            }
        } else {
            for (let i = 0; i < sedes.length; i++) {
                if(sedes[i].asoc_tipo == 0 && sedes[i].proveedor_id == null) {
                    $('#sede_id').append('<option value="'+sedes[i].id+'">'+sedes[i].nombre+'</option>');
                }
            }
        }       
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

    cargar_marcaciones();
});

/**
 * FECHAS
 */

function actualizar_fechas() {
    $("#fechas").modal("show");    
}

function registrar_fechas() {
    if(validar("#form_fechas")) {       
        $("#fechas").modal("hide");
        $("#cargando_pagina").show(); 
        //empleados
        var url_params = "";
        for (let i = 0; i < losEmpleados.length; i++) {
            url_params += (url_params != "" ? "&":"?")+"empleado[]="+losEmpleados[i].id;                
        }        
        //fechas
        url_params += (url_params != "" ? "&":"?")+"inicio="+db_fecha($("#fecha_inicio").val())+"&final="+db_fecha($("#fecha_final").val());
        //navegar
        window.location.href = default_server+"/admin/alimentacion/ranchofrio/registro"+url_params;      
    }
}

/**
 * EMPLEADOS
 */

function agregar_empleado() {
    $("#texto_busqueda").val("");
    $("#empleado_buscar_lista").html('<tr><td colspan="6" class="text-muted">Busque el empleado...</td></tr>');
    $("#buscar").modal("show");
}

function buscar_empleado() {
    var texto_busqueda = $("#texto_busqueda").val();
    if(texto_busqueda.length > 3) {
        $("#cargando_busqueda").show(); 
        $.ajax({
            type: "POST",
            url: default_server+"/json/empresa/empleado/buscar/detallado",
            data: {
                texto: texto_busqueda                
            },
            success: function(result){  
                $("#cargando_busqueda").hide(); 
                lista_busqueda = result;
                render_resultado_busqueda();
            },
            error: function(error) {   
                $("#cargando_busqueda").hide();              
                alerta(response_helper(error), false);      
            }
        });
    } else {
        alerta("Ingrese más de 3 carácteres para la busqueda.");
    }    
}

function render_resultado_busqueda() {
    var res_html = '';
    for (let i = 0; i < lista_busqueda.length; i++) {
        res_html += '<tr>'+
            '<td><small class="d-block text-muted">'+lista_busqueda[i].identidad_documento.abreviatura+': '+lista_busqueda[i].nro_documento+'</small><div class="lh-1">'+lista_busqueda[i].nombre+' '+lista_busqueda[i].apaterno+' '+lista_busqueda[i].amaterno+'</div></td>'+
            '<td>'+lista_busqueda[i].guardiania.abreviatura+'</td>'+
            '<td>'+lista_busqueda[i].turno.abreviatura+'</td>'+
            '<td>'+lista_busqueda[i].proyecto.nombre+'</td>'+
            '<td>'+(lista_busqueda[i].sede != null ? lista_busqueda[i].sede.nombre:'')+'</td>'+
            '<td><button class="btn btn-success btn-icon" onclick="seleccionar_empleado('+lista_busqueda[i].id+');" title="SELECCIONAR"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-checkbox"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11l3 3l8 -8" /><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9" /></svg></button></td>'+
        '</tr>';        
    }   

    if(res_html != '') {
        $("#empleado_buscar_lista").html(res_html);
    } else {
        $("#empleado_buscar_lista").html('<tr><td colspan="6" class="text-muted">No se encontraron resultados...</td> </tr>');
    }    
}

function seleccionar_empleado(ids) {       
    var objitem = elementId(ids, lista_busqueda);
    if(objitem != null) {   
        var existe = elementId(ids, losEmpleados);
        if(existe == null) {
            $("#buscar").modal("hide");
            $("#cargando_pagina").show(); 
            //empleados
            var url_params = "";
            for (let i = 0; i < losEmpleados.length; i++) {
                url_params += (url_params != "" ? "&":"?")+"empleado[]="+losEmpleados[i].id;                
            }
            url_params += (url_params != "" ? "&":"?")+"empleado[]="+objitem.id;
            //fechas
            url_params += (url_params != "" ? "&":"?")+"inicio="+fechaInicio+"&final="+fechaFinal;
            //navegar
            window.location.href = default_server+"/admin/alimentacion/ranchofrio/registro"+url_params;         
        } else {
            alerta("El empleado ya se encuentra seleccionado", false);
        }       
    }
    else
        alert("No se encontro el item");         
}

function remover_empleado(ids) {
    if(confirm("Esta seguro que desea remover el empleado de la lista?")){
        var existe = elementId(ids, losEmpleados);
        if(existe != null) {
            $("#cargando_pagina").show(); 
            //empleados
            var url_params = "";
            for (let i = 0; i < losEmpleados.length; i++) {
                if(losEmpleados[i].id != existe.id) {
                    url_params += (url_params != "" ? "&":"?")+"empleado[]="+losEmpleados[i].id;   
                }                               
            }
            //fechas
            url_params += (url_params != "" ? "&":"?")+"inicio="+fechaInicio+"&final="+fechaFinal;
            //navegar
            window.location.href = default_server+"/admin/alimentacion/ranchofrio/registro"+url_params;    
        } else {
            alerta("No se encontró el empleado seleccionado", false);
        } 
    }    
}

/**
 * CALENDARIO
 */

function cargar_marcaciones() {
    $("#cargando_marcaciones").show();  
    $.ajax({
        type: "POST",
        url: default_server+"/json/ranchofrio/visualizar",
        data: {
            fecha_inicio: fechaInicio,
            fecha_final: fechaFinal,
            empleados: losEmpleados.map(item => item.id)
        },
        success: function(result){   
            programaciones = result.programaciones;
            marcaciones = result.marcaciones;
            jc_render_Calendario("#calendario", fechaInicio, fechaFinal, losHorarios, losEmpleados, programaciones, marcaciones);
            $("#cargando_marcaciones").hide();
        },
        error: function(error) {   
            $("#cargando_marcaciones").hide();              
            alerta(response_helper(error), false);      
        }
    });    
}

function seleccionar_comida(data_text) {    
    editItem = JSON.parse(data_text);     
    limpiar('#form_comida');
    vaciar('#form_comida');

    $("#comida_empleado").val(editItem.empleado);
    $("#comida_fecha").val(dis_fecha(editItem.fecha));    
    $("#comida_horario").val(editItem.horario != null ? editItem.horario.nombre+' ['+editItem.horario.hora_inicio.substring(0, 5)+'-'+editItem.horario.hora_fin.substring(0, 5)+']' : 'RANCHO');

    if(editItem.marcacion_id == null) {
        $("#proveedor_id").val(0);
        $("#proveedor_id").trigger('change');  
        $("#sede_id").val(0);
        $("#marcacion_tipo").val(-1);
        $("#eliminar").attr('disabled', true);
    } else {
        $("#proveedor_id").val(editItem.marcacion.proveedor_id != null ? editItem.marcacion.proveedor_id : 0);
        $("#proveedor_id").trigger('change');
        $("#sede_id").val(editItem.marcacion.sede_id != null ? editItem.marcacion.sede_id : 0);
        $("#marcacion_tipo").val(editItem.marcacion.estado);
        $("#hora").val(dis_solo_hora(editItem.marcacion.fecha));
        $("#observaciones").val(editItem.marcacion.observaciones);
        $("#eliminar").attr('disabled', false);
    }
    $("#comida").modal("show");
}

function guardar_comida() {
    if(validar('#form_comida') && editItem != null) 
    {
        $("#comida").modal("hide");
        $("#cargando_pagina").show();  
        
        $.ajax({
            type: "POST",
            url: default_server+(editItem.marcacion_id != null ? "/json/ranchofrio/"+editItem.marcacion_id+"/modificar":"/json/ranchofrio/nuevo"),
            data: {
                empleado_id: editItem.empleado_id,
                proveedor_id: $("#proveedor_id").val(),
                sede_id: $("#sede_id").val(),
                fecha: editItem.fecha.substring(0, 10)+' '+$("#hora").val()+':00',
                horario_id: editItem.horario != null ? editItem.horario.id : 0,
                estado: $("#marcacion_tipo").val(),
                observaciones: $("#observaciones").val()
            },
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                cargar_marcaciones();
            },
            error: function(error) {   
                $("#cargando_pagina").hide();              
                alerta(response_helper(error), false);      
            }
        });        
    }    
}


function eliminar_comida() {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        if(editItem == null) {
            alerta("No se encontró el item", false);
            return;
        }

        if(editItem.marcacion_id == null) {
            alerta("No se encontró la marcación", false);
            return;
        }

        $("#comida").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/ranchofrio/"+editItem.marcacion_id+"/eliminar",        
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                cargar_marcaciones();
            },
            error: function(error) { 
                $("#cargando_pagina").hide();                
                alerta(response_helper(error), false);                       
            }
        });
    }
}