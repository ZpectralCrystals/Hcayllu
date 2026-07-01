
$( document ).ready(function() {

    $("#a_empleado_select").select2({
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        allowClear: true,
        dropdownParent: $('#asistencia'),
        placeholder: "TODOS",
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
                        text: safeText(obj.nro_documento)+' - '+obj.nombre+' '+safeText(obj.apaterno)+' '+safeText(obj.amaterno)
                    };
                  })
                };
            }
        }
    }); 

    $("#s_empleado_select").select2({
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        allowClear: true,
        dropdownParent: $('#servicio'),
        placeholder: "TODOS",
        ajax: {
            url: default_server+"/json/empresa/empleado/buscar/general",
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
                        text: safeText(obj.nro_documento)+' - '+obj.nombre+' '+safeText(obj.apaterno)+' '+safeText(obj.amaterno)
                    };
                  })
                };
            }
        }
    }).on('change', function () {
        get_programaciones();
    }); 

    $("#g_empleado_select").select2({
        width: '100%',
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        allowClear: true,
        dropdownParent: $('#servicio_general'),
        placeholder: "TODOS",
        ajax: {
            url: default_server+"/json/empresa/empleado/buscar/general",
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
                        text: safeText(obj.nro_documento)+' - '+obj.nombre+' '+safeText(obj.apaterno)+' '+safeText(obj.amaterno)
                    };
                  })
                };
            }
        }
    });
        
    $('#s_servicio_select').on('change', function() {        
        var item = $('#s_servicio_select').val();
        $('#s_proveedor_select').html('<option value="0">Seleccione...</option>');
        if(item != 0) {
            for (let i = 0; i < losProveedores.length; i++) {
                if(losProveedores[i].servicio_tipo_id == item)
                $('#s_proveedor_select').append('<option value="'+losProveedores[i].id+'">'+losProveedores[i].razon_social+'</option>');
            }
        }  
        $("#s_proveedor_select").trigger('change');           
    });

    $('#g_servicio_select').on('change', function() {        
        var item = $('#g_servicio_select').val();
        $('#g_proveedor_select').html('<option value="0">Seleccione...</option>');
        if(item != 0) {
            for (let i = 0; i < losProveedores.length; i++) {
                if(losProveedores[i].servicio_tipo_id == item)
                $('#g_proveedor_select').append('<option value="'+losProveedores[i].id+'">'+losProveedores[i].razon_social+'</option>');
            }
        }  
        $("#g_proveedor_select").trigger('change');           
    });


     /*
    const elem = document.getElementById('rango_fecha_select');
    const datepicker = new DateRangePicker(elem, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });*/ 
    const a_fecha_inicio = document.getElementById('a_fecha_inicio');
    const datepicker_a_fecha_inicio = new Datepicker(a_fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const a_fecha_final = document.getElementById('a_fecha_final');
    const datepicker_a_fecha_final = new Datepicker(a_fecha_final, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });

    const g_fecha_inicio = document.getElementById('g_fecha_inicio');
    const datepicker_g_fecha_inicio = new Datepicker(g_fecha_inicio, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });
    
    const g_fecha_final = document.getElementById('g_fecha_final');
    const datepicker_g_fecha_final = new Datepicker(g_fecha_final, {
        buttonClass: 'btn',
        format: 'dd/mm/yyyy',
        language: 'es',
        autohide: true
    });


});


function reporte_asistencia() {        
    limpiar('#form_asistencia');
    vaciar('#form_asistencia');
    $("#a_proyecto_select").val(0);
    $("#a_sede_select").val(0);
    $("#a_empleado_select").val('').trigger('change');  
    $("#asistencia").modal("show");
}

function iniciar_reporte_asistencia() {
    if(validar('#form_asistencia'))
    {
        $("#asistencia").modal("hide");

        var proyecto_id = $("#a_proyecto_select").val();
        var sede_id = $("#a_sede_select").val();
        var empleado_id = ($("#a_empleado_select").val() != null ? $("#a_empleado_select").val() : 0);
        var fecha_inicio = db_fecha($("#a_fecha_inicio").val()) + ' 00:00:00';
        var fecha_final = db_fecha($("#a_fecha_final").val()) + ' 00:00:00';   

        var ruta = default_server+'/admin/reportes/asistencia?fecha_inicio='+fecha_inicio+'&fecha_final='+fecha_final;

        if(proyecto_id != null) {
            ruta += '&proyecto_id='+proyecto_id;
        }

        if(sede_id != null) {
            ruta += '&sede_id='+sede_id;
        }

        if(empleado_id != null) {
            ruta += '&empleado_id='+empleado_id;
        }   

        window.open(ruta, '_blank').focus();
    }
}

/**
 * SERVICIOS
 */
function reporte_servicio_general() {
    limpiar('#form_servicio_general');
    vaciar('#form_servicio_general');
    $("#g_servicio_select").val(0).trigger('change'); 
    $("#g_empleado_select").val('').trigger('change');     
    $("#servicio_general").modal("show");
}

function iniciar_reporte_servicio_general() {
    if(validar('#form_servicio_general'))
    {
        $("#servicio_general").modal("hide");

        var servicio_tipo_id = $("#g_servicio_select").val();
        var proveedor_id = $("#g_proveedor_select").val();
        var empleado_id = ($("#g_empleado_select").val() != null ? $("#g_empleado_select").val() : 0);
        var fecha_inicio = db_fecha($("#g_fecha_inicio").val()) + ' 00:00:00';
        var fecha_final = db_fecha($("#g_fecha_final").val()) + ' 00:00:00'; 

        if(servicio_tipo_id == 2) {
            var ruta = default_server+'/admin/reportes/servicio/alimentacion?fecha_inicio='+fecha_inicio+'&fecha_final='+fecha_final;
        } else {
            var ruta = default_server+'/admin/reportes/servicio/general?fecha_inicio='+fecha_inicio+'&fecha_final='+fecha_final+'&servicio_tipo_id='+servicio_tipo_id;
        }        

        if(proveedor_id != null) {
            ruta += '&proveedor_id='+proveedor_id;
        }       

        if(empleado_id != null) {
            ruta += '&empleado_id='+empleado_id;
        }   

        window.open(ruta, '_blank').focus();
    }
}