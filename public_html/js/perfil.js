function modificar_password() 
{
    limpiar('#renovar');
    $("#p_password_old").val("");
    $("#p_password").val("");
    $("#p_password_confirmation").val("");
    $("#renovar").modal("show");
}

function guardar_password(e) {    
    if(!validar('#form_renovar')){
        e.preventDefault();
        return false;
    } else {
        $("#renovar").modal("hide");
        $("#cargando_pagina").show();    
        return true; 
    }
}