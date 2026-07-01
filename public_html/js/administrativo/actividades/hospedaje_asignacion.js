var tabla;
var editItem = 0;

$( document ).ready(function() {

    tabla = $("#t_empleados").DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 50,
        "order": [],
        "ajax": {
            "url":  default_server+"/json/hospedaje/empleado/listar",
            "type": "POST",
            "data": function ( d ) {
                d.turno_id = $("#turno_select").val();
                d.proyecto_id = $("#proyecto_select").val();
                d.categoria_id = $("#categoria_select").val();                
                d.guardiania_id = $("#guardiania_select").val();
                d.asignado = $("#asignado_select").val();
            },
            "error": default_error_handler        
        },
        "columns": [ 
            { "data": "nro_documento",
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+full.identidad_documento.abreviatura+'</small><div class="lh-1">'+data+'</div>';
                }        
            },
            { "data": "nombre" },
            { "data": "apaterno" },
            { "data": "amaterno" },
            { "data": "cargo",
                render: function ( data, type, full ) {                      
                    return '<small class="d-block text-muted">'+(full.categoria != null ? full.categoria.nombre : '')+'</small><div class="lh-1">'+safeText(data)+'</div>';
                }        
            },
            { "data": "proyecto.nombre", "orderable": false },   
            { "data": null, "searchable": false, "orderable": false,  className: "w-1",
                render: function ( data, type, full ) {                      
                   return '<small class="d-block text-muted">'+(full.turno != null ? full.turno.nombre : '')+'</small><div class="lh-1">'+(full.guardiania != null ? full.guardiania.nombre : '')+'</div>';
                }        
            },         
            { "data": null, "searchable": false, "orderable": false,
                render: function ( data, type, full ) {  
                    if(full.hospedajes.length > 0) {
                        return '<div class="text-success"><small class="d-block text-muted lh-1">'+safeText(full.hospedajes[0].proveedor.nro_documento)+'</small>'+full.hospedajes[0].proveedor.razon_social+'</div>';
                    } else {
                        return '<div class="text-muted">NO ASIGNADO</div>';
                    }                   
                }        
            },  
            { 
                "data": null,
                "searchable": false, "orderable": false, className: "w-1",
                    render: function ( data, type, full ) {   
                    var res = '<div class="btn-list flex-nowrap">'+                                
                                '<button onclick="asignar('+full.id+');" class="btn btn-success" title="ASIGNAR">'+
                                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-hotel-service"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8.5 10a1.5 1.5 0 0 1 -1.5 -1.5a5.5 5.5 0 0 1 11 0v10.5a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2c0 -1.38 .71 -2.444 1.88 -3.175l4.424 -2.765c1.055 -.66 1.696 -1.316 1.696 -2.56a2.5 2.5 0 1 0 -5 0a1.5 1.5 0 0 1 -1.5 1.5z" /></svg>'+
                                    'ASIGNAR'+
                                '</button>'+
                                (full.hospedajes.length > 0 ? '<button onclick="eliminar('+full.id+');" class="btn btn-icon btn-danger" title="ELIMINAR"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg></button>':'')+
                            '</div>';
                    return res;
                }
            }
        ],
        "dom": default_datatable_dom,
        "language": default_datatable_language,
        "initComplete" : default_datatable_buttons
    });
            
    $('#proyecto_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#turno_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#categoria_select').on('change', function() {        
        tabla.ajax.reload();        
    });

    $('#guardiania_select').on('change', function() {        
        tabla.ajax.reload();        
    }); 

    $('#asignado_select').on('change', function() {        
        tabla.ajax.reload();        
    });     

   $("#proveedor_id").select2({
        dropdownParent: $('#asignar'),
        width: '100%',        
        theme: 'bootstrap4',
        minimumInputLength: 3,
        language: "es",
        allowClear: true,
        placeholder: "Seleccione..",
        ajax: {
            url: default_server+"/json/proveedor/hospedaje/buscar",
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
                        text: safeText(obj.nro_documento)+' - '+obj.razon_social
                    };
                  })
                };
            }
        }
    });    

});


function asignar(iditem) 
{
    editItem = iditem;
    limpiar('#form_asignar');
    vaciar('#form_asignar');

    var data = tabla.rows().data();
    var objitem = elementId(iditem, data);

    if(objitem != null)
    {       
        $("#empleado_seleccionado").val(objitem.nombre+' '+objitem.apaterno+' '+objitem.amaterno);      
        $("#proveedor_id").val(0);
        $("#proveedor_id").trigger('change');     
        $("#asignar").modal("show");
    }
    else
        alert("No se encontro el item");          
}

function registrar () {
    if(validar('#form_asignar'))
    {
        $("#asignar").modal("hide");
        $("#cargando_pagina").show();  
        
        $.ajax({
            type: "POST",
            url: default_server+"/json/hospedaje/empleado/nuevo",
            data: {
                empleado_id: editItem,
                proveedor_id: $("#proveedor_id").val()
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


function eliminar(iditem) {
    if(confirm('Esta seguro que desea eliminar?'))
    {
        $("#cargando_pagina").show();  

        $.ajax({
            type: "POST",
            url: default_server+"/json/hospedaje/empleado/"+iditem+"/eliminar",        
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