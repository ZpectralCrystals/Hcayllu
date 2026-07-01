var asistencia_data = [];
var editItem = 0;

$( document ).ready(function() {
    //Control mes
    $("#mes").change(function(){ 
       cargar_asistencia_empleado($("#mes").val());
    });
    mp_iniciar("#mes");   
    
    const fecha = document.getElementById('fecha');
    const datepicker_fecha = new Datepicker(fecha, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

});

function cargar_asistencia_empleado(mes_selected) {
    $("#cargando_programacion").show();  
    $.ajax({
        type: "POST",
        url: default_server+'/json/asistencia/'+elEmpleado+'/visualizar',
        data: {           
            mes: mes_selected.substring(5, 7),
            year: mes_selected.substring(0, 4)
        },
        success: function(result){
            asistencia_data = result.asistencias;
            jc_calendario_render("#calendario", mes_selected, result.programaciones, result.asistencias);
            $("#cargando_programacion").hide();
        },
        error: function(error) {   
            $("#cargando_programacion").hide();              
            alerta(response_helper(error), false);      
        }
    });         
}


function nuevo() {
    editItem = 0;
    $("#titulo_editar").html("Nuevo registro"); 
    limpiar('#form_editar');
    vaciar('#form_editar');
    $("#eliminar").hide();  
    $("#empleado").val(empleadoNombre);    
    $("#guardiania_estado_id").val(0);
    $("#fecha").prop('disabled', false);   
    $("#editar").modal("show");
}

function jc_accion(iditem) 
{
    editItem = iditem;
    limpiar('#form_editar');
    vaciar('#form_editar');

    var objitem = elementId(iditem, asistencia_data);

    if(objitem != null)
    {   
        $("#empleado").val(empleadoNombre);    
        $("#fecha").val(dis_fecha(objitem.fecha));
        $("#guardiania_estado_id").val(objitem.guardiania_estado_id);
        $("#observaciones").val(safeText(objitem.observaciones)); 
        if(objitem.empleado_programacion != null) {
            $("#programacion").val(dis_fecha(objitem.empleado_programacion.fecha_inicio)+' - '+dis_fecha(objitem.empleado_programacion.fecha_fin)); 
        } else {
            $("#programacion").val('SIN PROGRAMACIÓN ASOCIADA'); 
        }
        $("#fecha").prop('disabled', true);
        $("#eliminar").show();  
        $("#titulo_editar").html("Modificar registro"); 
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
                url: default_server+"/json/asistencia/nuevo",
                data: {
                    empleado_id: elEmpleado,
                    fecha: db_fecha($("#fecha").val()) + ' 00:00:00',
                    guardiania_estado_id: $("#guardiania_estado_id").val(),
                    observaciones: $("#observaciones").val()                   
                },
                success: function(result){  
                    $("#cargando_pagina").hide(); 
                    alerta(result.message, true); 
                    cargar_asistencia_empleado($("#mes").val());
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
                url: default_server+"/json/asistencia/"+editItem+"/modificar",
                data: {                   
                    empleado_id: elEmpleado,
                    fecha: db_fecha($("#fecha").val()) + ' 00:00:00',
                    guardiania_estado_id: $("#guardiania_estado_id").val(),
                    observaciones: $("#observaciones").val()     
                },
                success: function(result){  
                    $("#cargando_pagina").hide(); 
                    alerta(result.message, true); 
                    cargar_asistencia_empleado($("#mes").val());
                },
                error: function(error) {  
                    $("#cargando_pagina").hide();               
                    alerta(response_helper(error), false);            
                }
            });
        }
    }    
}



function eliminar() {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#editar").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/asistencia/"+editItem+"/eliminar",        
            success: function(result){  
                $("#cargando_pagina").hide(); 
                alerta(result.message, true); 
                cargar_asistencia_empleado($("#mes").val());
            },
            error: function(error) { 
                $("#cargando_pagina").hide();                
                alerta(response_helper(error), false);                       
            }
        });
    }
}










/*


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
        res.push($(this).val());
    });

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
                    empleado_id: elEmpleado,               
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

*/

