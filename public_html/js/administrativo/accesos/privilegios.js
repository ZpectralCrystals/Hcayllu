function guardar() {
    if(confirm("Esta seguro que desea guardar?")) {
        $("#cargando_pagina").show();   
        
        var submodulos = [];
        $("#lista_modulos .form-check-input").each(function() {
            if($(this).is(':checked')){
                submodulos.push({
                    id: $(this).attr('id'),
                    modulo: $(this).data("modulo")
                }); 
            }        
        });

        $.ajax({
            type: "POST",
            url: default_server+'/json/roles/'+elRol+'/privilegios',
            data: { submodulos: submodulos },
            success: function(result){  
                alerta(result.message, true); 
                location.reload();
            },
            error: function(error) {          
                $("#cargando_pagina").hide();      
                alerta(response_helper(error), false);        
            },
            complete: function() {                
                  
            }
        });     
    }
}