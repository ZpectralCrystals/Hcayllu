

$( document ).ready(function() {
    //Control mes
    $("#mes").change(function(){
        cargar_actividades_empleados($("#mes").val());
    });
    mp_iniciar("#mes");
   
    
});

function cargar_actividades_empleados(mes_selected) {

    jc_calendario_render("#calendario", mes_selected, [], []);
    /*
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
    */  
}