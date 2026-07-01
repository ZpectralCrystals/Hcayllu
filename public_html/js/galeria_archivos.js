//#imagen_subir
//#galeria_list

function agregar_imagen() {
    $('#imagen_subir').trigger('click');
}

function cambio_imagen(input) {
    var imagenes = input.files;
    if (FileReader && imagenes && imagenes.length) {
        var fr = new FileReader();
        fr.onload = function () {
            //document.getElementById("imagen_perfil").src = fr.result;
            cargar_imagen(imagenes[0], fr.result);
        }
        fr.readAsDataURL(imagenes[0]);
    }
}

function cargar_imagen(in_file, fr_result) {

    //generamos identificador unico
    var img_ahora = new Date();
    var img_pre_codigo = ""+img_ahora.getFullYear()+(img_ahora.getMonth()+1)+img_ahora.getDate()+img_ahora.getHours()+img_ahora.getMinutes()+img_ahora.getSeconds()+img_ahora.getMilliseconds();

    $("#galeria_list").append(
        '<div id="img_item_'+img_pre_codigo+'" class="col-lg-6 col-md-12 col-sm-6">'+
            '<div class="card card-sm mb-2">'+
                '<div>'+
                    '<img id="img_file_'+img_pre_codigo+'" class="card-img-top">'+
                '</div>'+
                '<div class="progress progress-sm" style="border-radius: 0;">'+
                    '<div id="prog_item_'+img_pre_codigo+'" class="progress-bar bg-primary" style="width: 0%" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="0% Complete">'+
                        '<span class="visually-hidden">0% Complete</span>'+
                    '</div>'+
                '</div>                                       '+
                '<div class="card-body">'+
                    '<div class="row align-items-center">'+
                        '<div class="col-auto"><input id="radio_item_'+img_pre_codigo+'" type="radio" class="form-check-input" name="img_items" value="0"></div>'+
                        '<div class="col text-truncate">'+
                            '<div class="text-truncate">'+in_file.name+'</div>'+
                            '<div id="status_item_'+img_pre_codigo+'" class="lh-sm text-secondary">Cargando...</div>'+
                        '</div>'+
                        '<div id="but_cont_item_'+img_pre_codigo+'" class="col-auto">'+
                            '<a href="javascript:void(0);" class="text-danger" onclick="carg_cancelar('+img_pre_codigo+');">'+
                                '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>                                                   '+
                            '</a>'+
                        '</div>'+
                    '</div>'+
                '</div>'+
            '</div>'+
        '</div>'
    );

    document.getElementById("img_file_"+img_pre_codigo).src = fr_result;

    //formulario
    var formData = new FormData();
    formData.append("archivo", in_file);

    //xml request
    var xhr = new XMLHttpRequest();
    xhr.open("POST", default_server+'/json/archivo/nuevo');
    xhr.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));

    //en progreso
    xhr.upload.addEventListener("progress", function(evt){
        if (evt.lengthComputable) {
            var percentComplete = Math.round(evt.loaded / evt.total * 100);   
            $("#prog_item_"+img_pre_codigo).css('width', percentComplete+'%').attr('aria-valuenow', percentComplete);                         
        }
    }, false);

    //cancelado
    xhr.upload.addEventListener("abort", function(evt){
        img_remover(img_pre_codigo);
    }, false);

    //finalizado
    xhr.onreadystatechange = function (evt) {
        if (xhr.readyState == 4) {
            if(xhr.status == 200) {
                //si es correcto obtenemos el archivo id, ocultamos el progresbar y habilitamos la opcion eliminar
                var respuesta = JSON.parse(xhr.response);  
                var item_index = img_index(img_pre_codigo);
                //lista js
                fotos[item_index].id = respuesta.archivo.id;   
                //progres
                $("#prog_item_"+img_pre_codigo).closest(".progress").addClass("d-none");   
                //status
                $("#status_item_"+img_pre_codigo).removeClass("text-secondary").addClass("text-success");                
                $("#status_item_"+img_pre_codigo).html("Finalizado");
                //radio value
                $("#radio_item_"+img_pre_codigo).val(respuesta.archivo.id);
                //delete action
                $("#but_cont_item_"+img_pre_codigo).html(
                    '<a href="javascript:void(0);" class="text-danger" onclick="img_elimiar('+img_pre_codigo+');"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg></a>'
                );                                    
            }  
            else if(xhr.status == 0) {}// abort     
            else {     
                //si sale error ponemos el progres en rojo y habilitamos la opcion remover
                $("#but_cont_item_"+img_pre_codigo).html(
                    '<a href="javascript:void(0);" class="text-danger" onclick="img_remover('+img_pre_codigo+');"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg></a>'
                );

                $("#status_item_"+img_pre_codigo).removeClass("text-secondary").addClass("text-danger");                
                $("#status_item_"+img_pre_codigo).html("Error"); 

                $("#prog_item_"+img_pre_codigo).css('width', '100%').attr('aria-valuenow', 100);  
                $("#prog_item_"+img_pre_codigo).addClass('bg-red');

                if(xhr.status == 413)
                    alerta('Error: El Archivo a excedido el tamaño máximo!',false);
                else
                    alerta('Error: '+response_helper(xhr.response),false); 
            }
        }
    };  

    xhr.send(formData); 

    fotos.push({
        id: 0,
        codigo: img_pre_codigo,        
        nombre: in_file.name,
        formato: '',
        ruta: '',
        size: in_file.size,
        xhr: xhr
    });

}

function img_index(codigo) {
    var res = null;
    for (let i = 0; i < fotos.length; i++) {
        if(fotos[i].codigo == codigo)
        {
            res = i;
            break;
        }        
    }
    return res;
}

function carg_cancelar(codigo) {
    for (var i = 0; i < fotos.length; i++) {
        if(fotos[i].codigo == codigo) {
            fotos[i].xhr.abort();
            break;
        }
    } 
}

function img_remover(codigo) {
    var index_temp = img_index(codigo);
    $("#img_item_"+codigo).remove();
    fotos.splice(index_temp, 1);    
}

function img_elimiar(codigo) {
    if(confirm("Esta seguro que desea eliminar el archivo?"))
    {
        var index_temp = img_index(codigo);
        if(fotos[index_temp].id != 0) {
            $("#cargando_pagina").show();
            $.ajax({
                type: "DELETE",
                url: default_server+"/json/archivo/"+fotos[index_temp].id+"/eliminar",
                data: { },
                success: function(result){  
                    alerta(result.message, true); 
                    img_remover(codigo);                
                },
                error: function(error) {                
                    alerta(response_helper(error), false);                
                },
                complete: function() {
                    $("#cargando_pagina").hide();                
                }
            });   
        } else {
            img_remover(codigo);
        }             
    }
}

function get_fotos() {
    var temp = [];
    for (let i = 0; i < fotos.length; i++) {
        temp.push({
            id: fotos[i].id,        
            codigo: fotos[i].codigo,
            nombre: fotos[i].nombre
        });        
    }
    return temp;
}