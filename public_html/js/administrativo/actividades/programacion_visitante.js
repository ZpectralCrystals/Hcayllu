var editItem = 0;

$( document ).ready(function() {
    //Control mes
    $("#mes").change(function(){
        cargar_actividades_visitante($("#mes").val());
    });
    mp_iniciar("#mes");
   
    $("#fecha_inicio").on('input', function() {
        calcular_dias_nuevo();
    });

    $("#fecha_fin").on('input', function() {
        calcular_dias_nuevo();
    });
    
});

function cargar_actividades_visitante(mes_selected) {
    
    $("#cargando_programacion").show();  
    $.ajax({
        type: "POST",
        url: default_server+'/json/programacion/visitante/'+elVisitante+'/visualizar',
        data: {
            mes: mes_selected.substring(5, 7),
            year: mes_selected.substring(0, 4)
        },
        success: function(result){   
            jc_calendario_render("#calendario", mes_selected, result, []);
            $("#cargando_programacion").hide();
        },
        error: function(error) {   
            $("#cargando_programacion").hide();              
            alerta(response_helper(error), false);      
        }
    });        
}

function calcular_dias_nuevo() {
    if(validar('#form_editar')) {
        $("#dias").val(dif_dias(new Date(db_fecha($("#fecha_inicio").val())+' 00:00:00'), new Date(db_fecha($("#fecha_fin").val())+' 00:00:00')));
    } else {
        $("#dias").val('-');
    }  
}

function get_servicios() {
    var res = [];  
    $("#servicios input:checkbox:checked").each(function(){
        res.push(parseInt($(this).val()));
    });

    return res;
}

function serv_to_json(servs) {
    var res = "";
    if(servs.length > 0) {
        res += "[";
        for (let i = 0; i < servs.length; i++) {           
            res += (i != 0 ? ",":"")+servs[i];
        }
        res += "]";
    }
    return res;
}

function nuevo() {   
    editItem = 0;
    limpiar('#form_editar');
    vaciar('#form_editar'); 
    $('#servicios input[type=checkbox]').prop('checked', false); 
    $("#titulo").html('Nueva programación'); 
    $("#eliminar_programacion").hide();  
    $("#cargando_programar").hide();
    $("#guardar_reprogramacion").prop('disabled', false);
    $("#editar").modal("show");
}


function guardar_programacion() {
    if(validar('#form_editar'))
    {
        var servicios = get_servicios();        

        if(servicios.length == 0) {
            alerta('Debe seleccionar al menos un servicio', false);
            return;
        }     
        
        $("#editar").modal("hide");
        $("#cargando_pagina").show();

        if(editItem == 0)//nuevo
        {       
            $.ajax({
                type: "POST",
                url: default_server+"/json/programacion/visitante/nuevo",
                data: {
                    empleado_id: elVisitante,               
                    fecha_inicio: db_fecha($("#fecha_inicio").val()),
                    fecha_fin: db_fecha($("#fecha_fin").val()),
                    servicios: serv_to_json(servicios)
                },
                success: function(result){  
                    $("#cargando_pagina").hide(); 
                    alerta(result.message, true); 
                    cargar_actividades_visitante($("#mes").val());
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
                url: default_server+"/json/programacion/visitante/"+editItem+"/reprogramar",
                data: {
                    fecha_inicio: db_fecha($("#fecha_inicio").val()),
                    fecha_fin: db_fecha($("#fecha_fin").val()),
                    servicios: JSON.stringify(servicios)
                },
                success: function(result){  
                    $("#cargando_pagina").hide(); 
                    alerta(result.message, true); 
                    cargar_actividades_visitante($("#mes").val());
                },
                error: function(error) {   
                    $("#cargando_pagina").hide();              
                    alerta(response_helper(error), false);      
                }
            });

        }
    }
}

function eliminar_programacion() {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#editar").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/programacion/visitante/"+editItem+"/eliminar",        
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                cargar_actividades_visitante($("#mes").val());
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

//---------------------------------------------

function jc_accion(id_item) {
    editItem = id_item;    
    limpiar('#form_editar');
    vaciar('#form_editar');
    $("#titulo").html('Modificar programación'); 
    $('#servicios input[type=checkbox]').prop('checked', false);
    $("#cargando_programar").show();  
    $("#eliminar_programacion").show();  
    $("#guardar_reprogramacion").prop('disabled', true);
    $("#eliminar_programacion").prop('disabled', true);    
    $("#editar").modal("show");
    
    $.ajax({
        type: "POST",
        url: default_server+"/json/programacion/visitante/"+id_item+"/obtener",
        data: { },
        success: function(result){           
            $("#fecha_inicio").val(dis_fecha(result.fecha_inicio)); 
            $("#fecha_fin").val(dis_fecha(result.fecha_fin));     
            $("#dias").val(dif_dias(new Date(result.fecha_inicio), new Date(result.fecha_fin)));   
            var servicios = JSON.parse(result.servicios);
            for (var i = 0; i < servicios.length; i++) {
                $("#servicios input:checkbox[value='"+servicios[i]+"']").prop('checked', true);
            }
            $("#cargando_programar").hide();
            $("#guardar_reprogramacion").prop('disabled', false);
            $("#eliminar_programacion").prop('disabled', false);
        },
        error: function(error) {   
            $("#cargando_programar").hide();  
            $("#editar").modal("hide");
            alerta(response_helper(error), false);      
        }
    });
}

