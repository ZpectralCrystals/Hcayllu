var editItem = 0;

$( document ).ready(function() {
    
    //Control mes
    $("#mes").change(function(){
        cargar_programacion($("#mes").val());
    });
    mp_iniciar("#mes");

    $("#rep_fecha_fin").on('input', function() {
        if(validar('#form_reprogramar'))  {
            $("#rep_dias").val(dif_dias(new Date(db_fecha($("#rep_fecha_inicio").val())+' 00:00:00'), new Date(db_fecha($("#rep_fecha_fin").val())+' 00:00:00')));
        } else {
            $("#rep_dias").val('-');
        }
    });
});

/**
 * INICIAR PROGRAMACION
 */

function iniciar_configuracion() {
    limpiar('#form_iniciar');
    vaciar('#form_iniciar');
    $("#iniciar").modal("show");
}


function guardar_programacion() {
    if(validar('#form_iniciar'))
    {
        $("#iniciar").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/guardianias/iniciar",
            data: {
                fecha_inicio: db_fecha($("#fecha_inicio").val())
            },
            success: function(result){
                alerta(result.message, true); 
                location.reload();
            },
            error: function(error) {   
                $("#cargando_pagina").hide();              
                alerta(response_helper(error), false);      
            }
        });
    }
}

/**
 * PROGRAMACION
 */

function cargar_programacion(mes_selected) {
    $("#cargando_programacion").show();  
    $.ajax({
        type: "POST",
        url: default_server+"/json/guardianias/programacion",
        data: {
            mes: mes_selected.substring(5, 7),
            year: mes_selected.substring(0, 4)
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


function format_actividad(result) {    
    for (let i = 0; i < result.length; i++) {
        var actividades = [];
        const programaciones = result[i].programaciones;
        for (let j = 0; j < programaciones.length; j++) { 
            actividades = actividades.concat(get_dias(programaciones[j]));        
        }    
        result[i].actividades = actividades;    
    }

    return result;
}

function get_dias(programacion) {
    var activiades = [];
    let inicio = new Date(programacion.fecha_inicio.substring(0,10)+' 00:00:00');
    let fin = new Date(programacion.fecha_fin.substring(0,10)+' 00:00:00');

    while (inicio <= fin) {
        activiades.push({
            name: programacion.guardiania_estado.abreviatura,
            title: programacion.guardiania_estado.nombre,
            color: programacion.guardiania_estado.color,
            day: inicio.toISOString().substring(0,10)
        }); 
        inicio.setDate(inicio.getDate() + 1);
    } 
    
    return activiades;
}

function jc_accion(id_item) {

    editItem = id_item;
    limpiar('#form_reprogramar');
    vaciar('#form_reprogramar');
    $("#cargando_programar").show();  
    $("#guardar_reprogramacion").prop('disabled', true);
    $("#reprogramar").modal("show");
    
    $.ajax({
        type: "POST",
        url: default_server+"/json/guardianias/programacion/"+id_item+"/obtener",
        data: { },
        success: function(result){     
            $("#rep_guardiania").val(result.guardiania.nombre); 
            $("#rep_estado").val(result.guardiania_estado.abreviatura); 
            $("#rep_descripcion").val(result.guardiania_estado.descripcion); 
            $("#rep_fecha_inicio").val(dis_fecha(result.fecha_inicio)); 
            $("#rep_fecha_fin").val(dis_fecha(result.fecha_fin));     
            $("#rep_dias").val(dif_dias(new Date(result.fecha_inicio), new Date(result.fecha_fin))); //                   
            $("#cargando_programar").hide();
            $("#guardar_reprogramacion").prop('disabled', false);
        },
        error: function(error) {   
            $("#cargando_programar").hide();  
            $("#reprogramar").modal("hide");
            alerta(response_helper(error), false);      
        }
    });
}

function guardar_reprogramacion() {
    if(validar('#form_reprogramar'))
    {
        $("#reprogramar").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/guardianias/programacion/"+editItem+"/reprogramar",
            data: {                   
                fecha_fin: db_fecha($("#rep_fecha_fin").val())+' 00:00:00',
            },
            success: function(result){  
                alerta(result.message, true); 
                location.reload();
            },
            error: function(error) {  
                $("#cargando_pagina").hide();
                alerta(response_helper(error), false);
            }
        });
    }
}

//Diferencian en dias
function dif_dias(fecha1, fecha2) {
    var dias = fecha2.getTime() - fecha1.getTime();
    return ceros((Math.floor(dias / (1000 * 60 * 60 * 24)) + 1), 2);
}


/**
 * AMPLIAR
 */
function ampliar_configuracion() {
    $("#ampliar").modal("show");   
}

function iniciar_ampliacion() {
    if(confirm("Esta seguro que desea ampliar la programación?"))
    {
        $("#ampliar").modal("hide");
        $("#cargando_pagina").show();  
        $.ajax({
            type: "POST",
            url: default_server+"/json/guardianias/programar",
            data: {},
            success: function(result){          
                alerta(result.message, true); 
                location.reload();
            },
            error: function(error) {   
                $("#cargando_pagina").hide();              
                alerta(response_helper(error), false);      
            }
        });

    }
}