const jc_dias_de_semana = [6,0,1,2,3,4,5];

function jc_calendario_render(
    jc_contenedor,
    jc_year_month,
    jc_rangos,
    jc_actividades
) {
    const jc_inicio_dia = new Date(jc_year_month+'-01 00:00:00');
    //calculamos primer dia del calendario ([0,0])
    var jc_dia_calendario = new Date(jc_inicio_dia); 
    let jc_dia_semana = jc_dias_de_semana[jc_dia_calendario.getDay()];
    let jc_nuevo_primer_dia = jc_dia_calendario.setDate(jc_dia_calendario.getDate() - jc_dia_semana);
    jc_dia_calendario = new Date(jc_nuevo_primer_dia);

    //recorremos un caledario de 6 x 7
    var jc_html_calendar = '<table class="calendario"><thead><tr><th>LU</th><th>MA</th><th>MI</th><th>JU</th><th>VI</th><th>SA</th><th>DO</th></tr></thead><tbody>';
    for (let i = 0; i < 6; i++) {
        jc_html_calendar += '<tr>';//Fila
        for (let j = 0; j < 7; j++) {
            //Verificamos si el dia esta dentro del mes
            var jc_dia_dentro_mes = (jc_inicio_dia.getFullYear() === jc_dia_calendario.getFullYear() && jc_inicio_dia.getMonth() === jc_dia_calendario.getMonth()) ? true : false;
            jc_html_calendar += '<td class="'+(jc_dia_dentro_mes ? '':'dia_fuera_mes')+'">';//Columna
            //-----------------------------------------
            //Obtemeos el numero del dia            
            var jc_dia_calendario_numero = jc_dia_calendario.getDate();
            //Titulo (dia de mes)
            jc_html_calendar += '<div class="dia_mes">'+jc_dia_calendario_numero+'</div>';
            //Contenido
            jc_html_calendar += '<div class="dia_contenido">';
            //------------------
            var jc_html_actividad = jc_get_dia_actividad(jc_actividades, jc_dia_calendario);            
            //
            jc_html_calendar += jc_get_dia_rango(jc_rangos, jc_dia_calendario, jc_html_actividad); 
            //------------------
            jc_html_calendar += '</div>';
            //-----------------------------------------
            jc_html_calendar += '</td>';
            //Siguiente dia
            let jc_siguiente_dia_calenario = jc_dia_calendario.setDate(jc_dia_calendario.getDate() + 1);
            jc_dia_calendario = new Date(jc_siguiente_dia_calenario);
        }
        jc_html_calendar += '</tr>';
    }    
    jc_html_calendar += '</tbody></table>';

    $(jc_contenedor).html(jc_html_calendar);
}


function jc_get_dia_rango(jc_rangos, jc_dia, jc_actividad) {
    
    var jc_result = '';
    var jc_existe = false;

    for (let i = 0; i < jc_rangos.length; i++) {       
        var jc_rango = jc_rangos[i];    
        
        var jc_rango_start =  new Date(jc_rango.fecha_inicio.substring(0,10)+' 00:00:00');
        var jc_rango_end =  new Date(jc_rango.fecha_fin.substring(0,10)+' 23:59:00');
        
        if(jc_dia >= jc_rango_start && jc_dia <= jc_rango_end && jc_existe == false) {                       
           
            var jc_lado = '';
            if(jc_dia.getFullYear() === jc_rango_start.getFullYear() && jc_dia.getMonth() === jc_rango_start.getMonth() && jc_dia.getDate() === jc_rango_start.getDate()) {
                jc_lado = 'inicio';
            } else if(jc_dia.getFullYear() === jc_rango_end.getFullYear() && jc_dia.getMonth() === jc_rango_end.getMonth() && jc_dia.getDate() === jc_rango_end.getDate()) {
                jc_lado = 'fin';               
            }
            
            jc_result += '<div class="programacion '+jc_lado+' h  '+(jc_rango.asiste == 1 ? 'asiste':'')+' '+(jc_rango.esperado == 1 ? 'esperado':'')+'">'+jc_actividad+'</div>';
            jc_existe = true;
        }   
    }

    return jc_result;
}


function jc_get_dia_actividad(jc_actividades, jc_dia) { 
    var jc_result = '';
    
    for (let i = 0; i < jc_actividades.length; i++) {
        var jc_actividad_dia =  new Date(jc_actividades[i].fecha.substring(0,10)+' 00:00:00');

        if(jc_dia.getFullYear() === jc_actividad_dia.getFullYear() && jc_dia.getMonth() === jc_actividad_dia.getMonth() && jc_dia.getDate() === jc_actividad_dia.getDate()) {
            jc_result = '<div class="actividad_estado" onclick="jc_accion(\''+jc_actividades[i].id+'\')" style="background-color: '+jc_actividades[i].guardiania_estado.color+'; color: '+get_color_background(jc_actividades[i].guardiania_estado.color)+';" title="'+jc_actividades[i].guardiania_estado.descripcion+'">'+jc_actividades[i].guardiania_estado.abreviatura+'</div>';
        }
    }
    return jc_result;
}

