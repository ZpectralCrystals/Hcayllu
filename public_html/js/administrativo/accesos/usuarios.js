var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_usuario").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 100,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/usuarios",
            "type": "POST",
            "data": function ( d ) { 
                d.tipo_usuario = $("#tipo_usuario_select").val(); 
            },
            "error": default_error_handler        
        },
        "columns": [  
            { "data": "apodo", "orderable": false, className: "w-1" }, 
            { "data": "asoc_tipo", "searchable": false, "orderable": false, className: "w-1",
                render: function ( data, type, full ) {
                    return get_tipo(data);
                }        
            },           
            { "data": null, "orderable": false, "searchable": false, 
                render: function ( data, type, full ) {
                    if(full.asoc_tipo == 0)  {
                        return full.empleado.area ? textoMax(full.empleado.area.nombre, 30) : '-';
                    } else if(full.asoc_tipo == 1) {
                        return full.empleado.proveedor ? textoMax(full.empleado.proveedor.razon_social, 30) : '-';
                    } else {
                        return '-';
                    }
                }
            },
            { "data": "nombre", "orderable": false },
            { "data": "rol.nombre", "orderable": false,
                render: function ( data, type, full ) {
                    return full.rol ? full.rol.nombre : '-';
                }
            },
            { "data": "email" },                    
            { "data": "estado", "searchable": false, className: "w-1 text-center",
                render: function ( data, type, full ) {                      
                    if(data == 1)
                        return '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M9 11l3 3l8 -8"></path><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path></svg>';
                    else
                        return '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-x text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z"></path><path d="M9 9l6 6m0 -6l-6 6"></path></svg>';
                }        
            },  
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+
                                '<button class="btn btn-white btn-icon" onclick="modificar_'+(full.asoc_tipo == 0 ? 'empresa':'proveedor')+'('+full.id+');" title="MODIFICAR">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7h-3a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-3" /><path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" /><line x1="16" y1="5" x2="19" y2="8" /></svg>'+
                                '</button>'+
                                '<button class="btn btn-white btn-icon" onclick="cambiar_p('+full.id+');" title="CAMBIAR CONTRASEÑA">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="11" width="14" height="10" rx="2" /><circle cx="12" cy="16" r="1" /><path d="M8 11v-4a4 4 0 0 1 8 0v4" /></svg>'+
                                '</button>'+                                
                            '</div>';
                    return res;
                }
            }
        ],
        "dom": default_datatable_dom,
        "language": default_datatable_language,
        "initComplete" : default_datatable_buttons
    });

    $('#tipo_usuario_select').on('change', function() {
        tabla.ajax.reload();
    });

    $("#empresa_empleado_id").select2({
        dropdownParent: $('#nuevo_empresa'),
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        ajax: {
            url: default_server+"/json/empresa/empleado/buscar",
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
                            text: obj.nro_documento+' - '+obj.nombre+' '+obj.apaterno+' '+obj.amaterno
                        };
                    })
                };
            }
        }
    });

    $("#proveedor_empleado_id").select2({
        dropdownParent: $('#nuevo_proveedor'),
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        ajax: {
            url: default_server+"/json/proveedor/empleados/buscar",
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
                            text: obj.nro_documento+' - '+obj.nombre+' '+obj.apaterno+' '+obj.amaterno
                        };
                    })
                };
            }
        }
    }); 
    
    const toggleLinks = document.querySelectorAll('a.show_password');

    toggleLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            e.preventDefault();

            const inputGroup = link.closest(".input-group");
            const passwordInput = inputGroup.querySelector('input[type="password"], input[type="text"]');

            if (passwordInput) {
                const isPassword = passwordInput.type === "password";
                passwordInput.type = isPassword ? "text" : "password";
            }
        });
    });

    window.resetAllPasswordToggles = function () {
        toggleLinks.forEach(function (link) {
            const inputGroup = link.closest(".input-group");
            const passwordInput = inputGroup.querySelector('input[type="password"], input[type="text"]');
    
            if (passwordInput && passwordInput.type === "text") {
                passwordInput.type = "password";
            }
        });
    };
    
});

function get_tipo(tipo) {
    if(tipo == 0) {
        return '<span class="badge bg-blue-lt">EMPRESA</span>';
    } else if (tipo == 1) {
        return '<span class="badge bg-purple-lt">PROVEEDOR</span>';
    } else {
        return '<span class="badge">UNDEFINED</span>';
    }
}

//----EMPRESA

function nuevo_empresa() 
{
    editItem = 0;
    limpiar('#form_nuevo_empresa');
    vaciar('#form_nuevo_empresa');  
    $("#empresa_empleado_id").val(0);   
    $("#empresa_empleado_id").trigger('change');  
    $("#rol_id").val(0);
    resetAllPasswordToggles();
    $("#nuevo_empresa").modal("show");
}

function guardar_empresa_nuevo() 
{
    if(validar('#form_nuevo_empresa'))
    {
        $("#nuevo_empresa").modal("hide"); 
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/usuarios/empresa/nuevo",
            data: {
                rol_id: $("#rol_id").val(), 
                empleado_id: $("#empresa_empleado_id").val(),
                email: $("#e_email").val(), 
                password: $("#e_password").val(),
                password_confirmation: $("#e_password_confirmed").val()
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

//----PROVEEDOR

function nuevo_proveedor() {
    editItem = 0;
    limpiar('#form_nuevo_proveedor');
    vaciar('#form_nuevo_proveedor');  
    $("#proveedor_empleado_id").val(0);   
    $("#proveedor_empleado_id").trigger('change');      
    resetAllPasswordToggles();
    $("#nuevo_proveedor").modal("show");
}

function guardar_proveedor_nuevo() {
    if(validar('#form_nuevo_proveedor'))
    {
        $("#nuevo_proveedor").modal("hide"); 
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/usuarios/proveedor/nuevo",
            data: {
                empleado_id: $("#proveedor_empleado_id").val(),
                email: $("#p_email").val(), 
                password: $("#p_password").val(),
                password_confirmation: $("#p_password_confirmed").val()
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

function modificar_empresa(iditem) 
{
    editItem = iditem;
    limpiar('#form_empresa_modificar');
    vaciar('#form_empresa_modificar');

    var data = tabla.rows().data();
    var objitem = elementId(iditem, data);

    if(objitem != null)
    {        
        $("#m_rol_id").val(objitem.rol_id);  
        $("#me_apodo").val(objitem.apodo);             
        $('#e_estado').prop('checked', (objitem.estado == 1));
        $("#modificar_empresa").modal("show");
    }
    else
        alert("No se encontro el item");
}

function modificar_proveedor(iditem) 
{
    editItem = iditem;
    limpiar('#form_proveedor_modificar');
    vaciar('#form_proveedor_modificar');

    var data = tabla.rows().data();
    var objitem = elementId(iditem, data);

    if(objitem != null)
    {
        $("#mp_apodo").val(objitem.apodo);             
        $('#p_estado').prop('checked', (objitem.estado == 1));
        $("#modificar_proveedor").modal("show");
    }
    else
        alert("No se encontro el item");
}

function guardar_empresa_modificar() 
{
    if(validar('#form_empresa_modificar'))
    {
        $("#modificar_empresa").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/usuarios/empresa/"+editItem+"/modificar",
            data: {                   
                rol_id: $("#m_rol_id").val(),                  
                estado: ($("#e_estado").is(':checked') ? 1 : 0 )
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

function guardar_proveedor_modificar() 
{
    if(validar('#form_proveedor_modificar'))
    {
        $("#modificar_proveedor").modal("hide");
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/usuarios/proveedor/"+editItem+"/modificar",
            data: {                                    
                estado: ($("#p_estado").is(':checked') ? 1 : 0 )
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

function cambiar_p(iditem) 
{
    editItem = iditem;
    limpiar('#form_password');
    vaciar('#form_password');

    var data = tabla.rows().data();
    var objitem = elementId(iditem, data);

    if(objitem != null)
    {        
        $("#p_apodo").val(objitem.apodo);   
        resetAllPasswordToggles();          
        $("#m_password").modal("show");
    }
    else
        alert("No se encontro el item");
}


function guardar_password() {
    if(validar('#form_password'))
    {
        $("#m_password").modal("hide");
        $("#cargando_pagina").show();  
       
        $.ajax({
            type: "POST",
            url: default_server+"/json/usuarios/"+editItem+"/password",
            data: {                   
                password: $("#pchange").val(),                  
                password_confirmation: $("#pchange_confirmed").val(),  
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