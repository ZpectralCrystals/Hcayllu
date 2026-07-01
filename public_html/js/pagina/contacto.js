email

function enviar() 
{
    if(validar('#form_editar'))
    {
        $.ajax({
            type: "POST",
            url: default_server+"/email",
            data: {
                nombre: $("#nombre").val(),
                correo: $("#correo").val(),
                mensaje: $("#mensaje").val(),
            },
            success: function(result){  
                limpiar('#form_editar');
                vaciar('#form_editar');
                $("#mensaje").val("");
                alerta(result.message, true);                 
            },
            error: function(error) {   
            }
        });
    }    
}