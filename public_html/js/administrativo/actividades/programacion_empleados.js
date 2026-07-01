var editEmpleado = 0;
var editProgramacion = 0;
var lista_busqueda = [];

$( document ).ready(function() {
    //Control mes
    $("#mes").change(function(){
        cargar_programacion_empleados($("#mes").val());
    });
    mp_iniciar("#mes");
   
    const p_fecha_inicio = document.getElementById('p_fecha_inicio');
    const datepicker_p_fecha_inicio = new Datepicker(p_fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const p_fecha_fin = document.getElementById('p_fecha_fin');
    const datepicker_p_fecha_fin = new Datepicker(p_fecha_fin, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const p_turno_dia_fecha_inicio = document.getElementById('p_turno_dia_fecha_inicio');
    const datepicker_p_turno_dia_fecha_inicio = new Datepicker(p_turno_dia_fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const p_turno_dia_fecha_fin = document.getElementById('p_turno_dia_fecha_fin');
    const datepicker_p_turno_dia_fecha_fin = new Datepicker(p_turno_dia_fecha_fin, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const p_turno_noche_fecha_inicio = document.getElementById('p_turno_noche_fecha_inicio');
    const datepicker_p_turno_noche_fecha_inicio = new Datepicker(p_turno_noche_fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const p_turno_noche_fecha_fin = document.getElementById('p_turno_noche_fecha_fin');
    const datepicker_p_turno_noche_fecha_fin = new Datepicker(p_turno_noche_fecha_fin, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });
    
});

/**
 * GESTIONAR EMPLEADOS
 */

function agregar_empleado() {
    $("#texto_busqueda").val("");
    $("#empleado_buscar_lista").html('<tr><td colspan="6" class="text-muted">Busque el empleado...</td></tr>');
    $("#buscar").modal("show");
}

function buscar_empleado() {
    var texto_busqueda = $("#texto_busqueda").val();
    console.log(texto_busqueda);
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
            var emp_list = "";
            for (let i = 0; i < losEmpleados.length; i++) {
                emp_list += (emp_list != "" ? "&":"?")+"empleado[]="+losEmpleados[i].id;                
            }
            emp_list += (emp_list != "" ? "&":"?")+"empleado[]="+objitem.id;
            window.location.href = default_server+"/admin/actividades/empleados/programacion"+emp_list;            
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
            var emp_list = "";
            for (let i = 0; i < losEmpleados.length; i++) {
                if(losEmpleados[i].id != existe.id) {
                    emp_list += (emp_list != "" ? "&":"?")+"empleado[]="+losEmpleados[i].id;
                }                 
            }
            window.location.href = default_server+"/admin/actividades/empleados/programacion"+emp_list;   
        } else {
            alerta("No se encontró el empleado seleccionado", false);
        } 
    }    
}

/**
 * GESTIONAR PROGRAMACIONES
 */
function cargar_programacion_empleados(mes_selected) {

    $("#cargando_programacion").show();  
    $.ajax({
        type: "POST",
        url: default_server+"/json/programacion/empleado/visualizar",
        data: {
            mes: mes_selected.substring(5, 7),
            year: mes_selected.substring(0, 4),
            prog_empleados: losEmpleados
        },
        success: function(result){   
            jc_calendario_render("#calendario", mes_selected, result);
            $("#cargando_programacion").hide();
        },
        error: function(error) {   
            $("#cargando_programacion").hide();              
            alerta(response_helper(error), false);      
        }
    });    
}

function nueva_programacion(ide) {
    editEmpleado = ide;
    editProgramacion = 0;
    var existe = elementId(ide, losEmpleados);
    limpiar('#form_programar');
    vaciar('#form_programar');
    $("#cargando_programar").hide();

    if(existe != null) {         
        $("#p_empleado").val(existe.nombre+" "+existe.apaterno+" "+existe.amaterno);
        $("#p_guardiania").val(existe.guardiania.nombre);
        $("#p_turno").val(existe.turno ? existe.turno.nombre : "SIN TURNO");
        $("#p_asiste").val("-1");        
        $("#p_asiste").prop('disabled', false);
        $("#eliminar_programacion").prop('disabled', true);    
        $("#p_titulo").html("NUEVA PROGRAMACIÓN");
        if(existe.turno_id == 3) {//turno d/n
            $("#p_turno_dia_fecha_inicio").prop('disabled', false);
            $("#p_turno_dia_fecha_fin").prop('disabled', false);
            $("#p_turno_noche_fecha_inicio").prop('disabled', false);
            $("#p_turno_noche_fecha_fin").prop('disabled', false);
        } else {
            $("#p_turno_dia_fecha_inicio").prop('disabled', true);
            $("#p_turno_dia_fecha_fin").prop('disabled', true);
            $("#p_turno_noche_fecha_inicio").prop('disabled', true);
            $("#p_turno_noche_fecha_fin").prop('disabled', true);
        }
        $("#programar").modal("show");       
    } else {
        alerta("No se encontró el empleado seleccionado", false);
    } 
}

//nueva programacion desde guardiania
function jc_guardia(gide, gasi, gini, gfin) {
    editEmpleado = gide;
    editProgramacion = 0;
    var existe = elementId(gide, losEmpleados);
    limpiar('#form_programar');
    vaciar('#form_programar');
    $("#cargando_programar").hide();

    if(existe != null) {         
        $("#p_empleado").val(existe.nombre+" "+existe.apaterno+" "+existe.amaterno);
        $("#p_guardiania").val(existe.guardiania.nombre);
        $("#p_turno").val(existe.turno ? existe.turno.nombre : "SIN TURNO");
        $("#p_asiste").val(gasi); 
        $("#p_asiste").prop('disabled', false);
        $("#p_fecha_inicio").val(dis_fecha(gini)); 
        $("#p_fecha_fin").val(dis_fecha(gfin));      
        $("#p_titulo").html("NUEVA PROGRAMACIÓN");    
        if(existe.turno_id == 3 && gasi == 1) {//turno d/n
            $("#p_turno_dia_fecha_inicio").prop('disabled', false);
            $("#p_turno_dia_fecha_fin").prop('disabled', false);
            $("#p_turno_noche_fecha_inicio").prop('disabled', false);
            $("#p_turno_noche_fecha_fin").prop('disabled', false);
        } else {
            $("#p_turno_dia_fecha_inicio").prop('disabled', true);
            $("#p_turno_dia_fecha_fin").prop('disabled', true);
            $("#p_turno_noche_fecha_inicio").prop('disabled', true);
            $("#p_turno_noche_fecha_fin").prop('disabled', true);
        }        
        $("#programar").modal("show");       
    } else {
        alerta("No se encontró el empleado seleccionado", false);
    }
}

//modificar programacion
function jc_accion(id_item) {
    editProgramacion = id_item;  
    editEmpleado = 0;
    limpiar('#form_programar');
    vaciar('#form_programar');
    $("#cargando_programar").show();  
    $("#guardar_programacion").prop('disabled', true);
    $("#eliminar_programacion").prop('disabled', true);    
    $("#programar").modal("show");
    
    $.ajax({
        type: "POST",
        url: default_server+"/json/programacion/empleado/"+id_item+"/obtener",
        data: { },
        success: function(result){   
            editEmpleado = result.empleado.id;
            $("#p_empleado").val(result.empleado.nombre+' '+result.empleado.apaterno+' '+result.empleado.amaterno);
            $("#p_guardiania").val(result.guardiania.nombre);
            $("#p_turno").val(result.empleado.turno ? result.empleado.turno.nombre : "SIN TURNO");
            $("#p_asiste").val(result.asiste);
            $("#p_asiste").prop('disabled', true);
            $("#p_fecha_inicio").val(dis_fecha(result.fecha_inicio));
            $("#p_fecha_fin").val(dis_fecha(result.fecha_fin));
            $("#p_titulo").html("MODIFICAR PROGRAMACIÓN"); 
            if(result.empleado.turno_id == 3) {//si es turno d/n
                $("#p_turno_dia_fecha_inicio").prop('disabled', false);
                $("#p_turno_dia_fecha_fin").prop('disabled', false);
                $("#p_turno_noche_fecha_inicio").prop('disabled', false);
                $("#p_turno_noche_fecha_fin").prop('disabled', false);                
                var programacion_turnos = result.programacion_empleado_turnos;
                for (let i = 0; i < programacion_turnos.length; i++) {
                    if(programacion_turnos[i].turno_id == 1) {//dia
                        $("#p_turno_dia_fecha_inicio").val(dis_fecha(programacion_turnos[i].fecha_inicio));
                        $("#p_turno_dia_fecha_fin").val(dis_fecha(programacion_turnos[i].fecha_fin));
                    } else if(programacion_turnos[i].turno_id == 2) {//noche
                        $("#p_turno_noche_fecha_inicio").val(dis_fecha(programacion_turnos[i].fecha_inicio));
                        $("#p_turno_noche_fecha_fin").val(dis_fecha(programacion_turnos[i].fecha_fin));
                    }
                }
            } else {
                $("#p_turno_dia_fecha_inicio").prop('disabled', true);
                $("#p_turno_dia_fecha_fin").prop('disabled', true);
                $("#p_turno_noche_fecha_inicio").prop('disabled', true);
                $("#p_turno_noche_fecha_fin").prop('disabled', true);
            }            
            $("#cargando_programar").hide();
            $("#guardar_programacion").prop('disabled', false);
            $("#eliminar_programacion").prop('disabled', false);
        },
        error: function(error) {   
            $("#cargando_programar").hide();  
            $("#programar").modal("hide");
            alerta(response_helper(error), false);      
        }
    });
}

//GUARDAR PROGRAMACION
function guardar_programacion() {
    if(validar('#form_programar'))
    {
        $("#programar").modal("hide");
        $("#cargando_pagina").show();

        $.ajax({
            type: "POST",
            url: default_server+(editProgramacion == 0 ? "/json/programacion/empleado/nuevo" : "/json/programacion/empleado/"+editProgramacion+"/reprogramar"),
            data: {
                empleado_id: editEmpleado,
                asiste: $("#p_asiste").val(), 
                fecha_inicio: db_fecha($("#p_fecha_inicio").val())+' 00:00:00',   
                fecha_fin: db_fecha($("#p_fecha_fin").val())+' 00:00:00',
                turno_dia_fecha_inicio: $("#p_turno_dia_fecha_inicio").val() != "" ? db_fecha($("#p_turno_dia_fecha_inicio").val())+' 00:00:00' : null,
                turno_dia_fecha_fin: $("#p_turno_dia_fecha_fin").val() != "" ? db_fecha($("#p_turno_dia_fecha_fin").val())+' 00:00:00' : null,
                turno_noche_fecha_inicio: $("#p_turno_noche_fecha_inicio").val() != "" ? db_fecha($("#p_turno_noche_fecha_inicio").val())+' 00:00:00' : null,
                turno_noche_fecha_fin: $("#p_turno_noche_fecha_fin").val() != "" ? db_fecha($("#p_turno_noche_fecha_fin").val())+' 00:00:00' : null
            },
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                cargar_programacion_empleados($("#mes").val());
            },
            error: function(error) {   
                $("#cargando_pagina").hide();              
                alerta(response_helper(error), false);      
            }
        });
    }
}

function eliminar_programacion() {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#programar").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/programacion/empleado/"+editProgramacion+"/eliminar",        
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                cargar_programacion_empleados($("#mes").val());
            },
            error: function(error) { 
                $("#cargando_pagina").hide();                
                alerta(response_helper(error), false);                       
            }
        });
    }
}


